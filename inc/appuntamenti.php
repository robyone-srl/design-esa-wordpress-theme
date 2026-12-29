<?php

/**
 * Orari prenotabili delle unità organizzative.
 *
 * Un plugin può collegare un sistema esterno con due filtri:
 * - dci_appuntamenti_disponibili: restituisce gli orari al posto di quelli calcolati dal tema;
 * - dci_prenota_appuntamento: riceve i dati della prenotazione prima del salvataggio e può rifiutarla con un WP_Error.
 */

/**
 * restituisce le fasce settimanali valide di un'unità organizzativa; nessuna se la gestione degli appuntamenti è
 * disabilitata, così l'ufficio non è prenotabile
 * @param int $ufficio_id
 * @return array elenco di array con giorno (1 = lunedì), dalle, alle (H:i)
 */
function dci_get_fasce_appuntamenti($ufficio_id) {
    if (!dci_get_option('gestisci_appuntamenti', 'servizi')) {
        return array();
    }

    $fasce = dci_get_meta('fasce_appuntamenti', '_dci_unita_organizzativa_', $ufficio_id);

    return array_filter(is_array($fasce) ? $fasce : array(), function ($fascia) {
        return !empty($fascia['giorno'])
            && preg_match('/^\d\d:\d\d$/', $fascia['dalle'] ?? '')
            && preg_match('/^\d\d:\d\d$/', $fascia['alle'] ?? '')
            && $fascia['dalle'] < $fascia['alle'];
    });
}

/**
 * indica se un'unità organizzativa può ricevere prenotazioni
 * @param int $ufficio_id
 * @return bool
 */
function dci_is_ufficio_prenotabile($ufficio_id) {
    return has_filter('dci_appuntamenti_disponibili') || dci_get_fasce_appuntamenti($ufficio_id);
}

/**
 * restituisce gli orari liberi di un'unità organizzativa in un mese, a partire da domani
 * @param int $ufficio_id
 * @param string $mese Y-m
 * @return array elenco di array con startDate e endDate (Y-m-d\TH:i)
 */
function dci_get_appuntamenti_disponibili($ufficio_id, $mese) {
    /**
     * @param array|null $orari null per usare il calcolo del tema, altrimenti elenco di array con startDate e endDate (Y-m-d\TH:i)
     * @param int $ufficio_id
     * @param string $mese Y-m
     */
    $orari = apply_filters('dci_appuntamenti_disponibili', null, $ufficio_id, $mese);
    if (is_array($orari)) {
        return $orari;
    }

    $fasce = dci_get_fasce_appuntamenti($ufficio_id);
    if (!$fasce) {
        return array();
    }

    $durata = max(5, absint(dci_get_meta('durata_appuntamenti', '_dci_unita_organizzativa_', $ufficio_id)) ?: 30);
    $chiusure = array_merge(
        (array) dci_get_option('chiusure_appuntamenti', 'servizi'),
        (array) dci_get_meta('chiusure_appuntamenti', '_dci_unita_organizzativa_', $ufficio_id)
    );
    $occupati = dci_get_appuntamenti_occupati($ufficio_id, $mese);
    $oggi = wp_date('Y-m-d');

    $orari = array();
    $giorno = new DateTimeImmutable($mese . '-01', wp_timezone());
    for (; $giorno->format('Y-m') === $mese; $giorno = $giorno->modify('+1 day')) {
        $data = $giorno->format('Y-m-d');
        if ($data <= $oggi || in_array($data, $chiusure, true)) {
            continue;
        }
        foreach ($fasce as $fascia) {
            if ($fascia['giorno'] !== $giorno->format('N')) {
                continue;
            }
            // calcolo in minuti, così il cambio dell'ora legale non sposta gli orari
            $minuti = function ($ora) {
                return (int) substr($ora, 0, 2) * 60 + (int) substr($ora, 3, 2);
            };
            for ($m = $minuti($fascia['dalle']); $m + $durata <= $minuti($fascia['alle']); $m += $durata) {
                $inizio = $data . 'T' . sprintf('%02d:%02d', intdiv($m, 60), $m % 60);
                $fine = $data . 'T' . sprintf('%02d:%02d', intdiv($m + $durata, 60), ($m + $durata) % 60);
                foreach ($occupati as $occupato) {
                    if ($inizio < $occupato[1] && $fine > $occupato[0]) {
                        continue 2;
                    }
                }
                $orari[$inizio] = array('startDate' => $inizio, 'endDate' => $fine);
            }
        }
    }
    ksort($orari);

    return array_values($orari);
}

/**
 * restituisce gli orari già prenotati; spostando un appuntamento nel cestino il suo orario torna libero
 * @param int $ufficio_id
 * @param string $mese Y-m
 * @return array elenco di coppie inizio, fine
 */
function dci_get_appuntamenti_occupati($ufficio_id, $mese) {
    $appuntamenti = get_posts(array(
        'post_type' => 'appuntamento',
        'post_status' => array('draft', 'pending', 'private', 'publish', 'future'),
        'numberposts' => -1,
        'fields' => 'ids',
        'meta_key' => '_dci_appuntamento_orario',
        'meta_value' => $ufficio_id . '|' . $mese,
        'meta_compare' => 'LIKE',
    ));

    $occupati = array();
    foreach ($appuntamenti as $id) {
        list($ufficio, $inizio, $fine) = explode('|', get_post_meta($id, '_dci_appuntamento_orario', true));
        // LIKE trova anche gli uffici il cui id finisce con le stesse cifre
        if ((int) $ufficio === (int) $ufficio_id) {
            $occupati[] = array($inizio, $fine);
        }
    }
    return $occupati;
}

/**
 * orari liberi per il modulo di prenotazione: month (1-12, dal mese corrente in avanti) e office (id)
 */
add_action('rest_api_init', function () {
    register_rest_route('wp/v2', '/appuntamenti/disponibili/', array(
        'methods' => 'GET',
        'callback' => 'dci_rest_appuntamenti_disponibili',
        'permission_callback' => '__return_true',
    ));
});

function dci_rest_appuntamenti_disponibili(WP_REST_Request $request) {
    $mese = absint($request->get_param('month'));
    $ufficio_id = absint($request->get_param('office'));
    if ($mese < 1 || $mese > 12 || !dci_is_ufficio_valido($ufficio_id)) {
        return new WP_Error('dci_parametri', 'Parametri non validi', array('status' => 400));
    }

    $anno = (int) wp_date('Y') + ($mese < (int) wp_date('n') ? 1 : 0);
    $orari = dci_get_appuntamenti_disponibili($ufficio_id, sprintf('%d-%02d', $anno, $mese));

    $risposta = new WP_REST_Response(array($mese => $orari));
    $risposta->header('Cache-Control', 'no-store');
    return $risposta;
}

function dci_is_ufficio_valido($ufficio_id) {
    return get_post_type($ufficio_id) === 'unita_organizzativa' && get_post_status($ufficio_id) === 'publish';
}

/**
 * controlla che l'orario sia ancora libero e salva l'appuntamento; il blocco evita due prenotazioni contemporanee
 * @param array $dati ufficio_id, inizio, fine, sede, servizio, nome, cognome, email, dettagli
 * @return int|WP_Error id dell'appuntamento
 */
function dci_prenota_appuntamento($dati) {
    if (!dci_is_ufficio_valido($dati['ufficio_id']) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])-\d\dT\d\d:\d\d$/', $dati['inizio'])) {
        return new WP_Error('dati', 'Ufficio o orario non validi.');
    }

    require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
    $blocco = 'dci_appuntamenti_' . $dati['ufficio_id'];
    for ($tentativi = 0; !WP_Upgrader::create_lock($blocco, 30); $tentativi++) {
        if ($tentativi >= 10) {
            return new WP_Error('occupato', 'Il servizio è momentaneamente occupato. Riprova tra qualche secondo.');
        }
        usleep(300000);
    }

    try {
        $orari = dci_get_appuntamenti_disponibili($dati['ufficio_id'], substr($dati['inizio'], 0, 7));
        $libero = array_filter($orari, function ($orario) use ($dati) {
            return $orario['startDate'] === $dati['inizio'] && $orario['endDate'] === $dati['fine'];
        });
        if (!$libero) {
            return new WP_Error('non_disponibile', 'L\'orario scelto non è più disponibile. Scegline un altro.');
        }

        /**
         * @param true|WP_Error $esito WP_Error per rifiutare la prenotazione: il messaggio viene mostrato all'utente
         * @param array $dati
         */
        $esito = apply_filters('dci_prenota_appuntamento', true, $dati);
        if (is_wp_error($esito)) {
            return $esito;
        }

        return wp_insert_post(array(
            'post_type' => 'appuntamento',
            'post_title' => wp_slash(htmlspecialchars($dati['cognome'] . ' ' . $dati['nome'])),
            'meta_input' => array(
                '_dci_appuntamento_orario' => implode('|', array($dati['ufficio_id'], $dati['inizio'], $dati['fine'])),
            ),
        ), true);
    } finally {
        WP_Upgrader::release_lock($blocco);
    }
}

/**
 * restituisce i motivi aggiuntivi: quelli validi per tutti gli uffici e quelli dell'ufficio
 * @param int $ufficio_id
 * @return array
 */
function dci_get_motivi_appuntamento($ufficio_id) {
    return array_values(array_unique(array_filter(array_merge(
        (array) dci_get_meta('motivi_appuntamenti', '_dci_unita_organizzativa_', $ufficio_id),
        (array) dci_get_option('motivi_appuntamenti', 'servizi')
    ))));
}
