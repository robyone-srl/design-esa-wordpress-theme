<?php

/**
 * Notifiche email per appuntamenti e richieste di assistenza, report periodico delle valutazioni.
 * Destinatari e frequenza: Configurazione > Servizi
 */

/**
 * restituisce gli indirizzi email validi salvati in un'opzione della pagina Servizi
 * @param string $opzione
 * @return array
 */
function dci_get_destinatari_email($opzione) {
    return array_values(array_filter((array) dci_get_option($opzione, 'servizi'), 'is_email'));
}

/**
 * converte in testo semplice un valore salvato dai moduli pubblici (codificato sia dal JS sia dal PHP)
 */
function dci_testo_email($valore) {
    return trim(html_entity_decode(html_entity_decode((string) $valore, ENT_QUOTES), ENT_QUOTES));
}

/**
 * invia un'email di testo; se fallisce lo scrive nel log
 */
function dci_invia_email($destinatari, $oggetto, $righe, $headers = array()) {
    $nome_sito = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
    $inviata = wp_mail($destinatari, '[' . $nome_sito . '] ' . $oggetto, implode("\n", $righe), $headers);
    if (!$inviata) {
        error_log('Design ESA: invio email non riuscito: ' . $oggetto);
    }
    return $inviata;
}

/**
 * programma la notifica di un contenuto appena salvato: l'invio avviene con WP-Cron, così non rallenta il modulo
 * @param int $post_id
 */
function dci_programma_notifica($post_id) {
    $tipo = get_post_type($post_id);
    if (!dci_get_destinatari_email('email_notifiche_' . $tipo)) {
        return;
    }

    // i moduli sono pubblici: il limite evita che un bot riempia la casella
    $massimo = 30;
    $inviate = (int) get_transient('dci_notifiche_' . $tipo);
    if ($inviate >= $massimo) {
        return;
    }
    set_transient('dci_notifiche_' . $tipo, ++$inviate, HOUR_IN_SECONDS);

    wp_schedule_single_event(time(), 'dci_invia_notifica', array($post_id, $inviate === $massimo));
}

/**
 * invia la notifica di un appuntamento o di una richiesta di assistenza
 * @param int $post_id
 * @param bool $limite_raggiunto
 */
function dci_invia_notifica($post_id, $limite_raggiunto = false) {
    $post = get_post($post_id);
    if (!$post) {
        return;
    }

    $meta = function ($campo) use ($post) {
        return dci_testo_email(get_post_meta($post->ID, '_dci_' . $post->post_type . '_' . $campo, true));
    };
    $data = function ($campo) use ($meta) {
        $valore = date_create($meta($campo) ?: 'invalid');
        return $valore ? $valore->format('d/m/Y H:i') : '';
    };

    if ($post->post_type === 'appuntamento') {
        $oggetto = 'Nuova richiesta di appuntamento';
        $email = $meta('email_richiedente');
        $campi = array(
            'Richiedente' => dci_testo_email($post->post_title),
            'Email' => $email,
            'Servizio' => $meta('servizio'),
            'Ufficio' => $meta('unita_organizzativa'),
            'Sede' => $meta('sede'),
            'Inizio' => $data('data_ora_inizio_appuntamento'),
            'Fine' => $data('data_ora_fine_appuntamento'),
            'Dettagli' => $meta('dettaglio_richiesta'),
        );
    } else {
        $oggetto = 'Nuova richiesta di assistenza';
        $email = $meta('email');
        $campi = array(
            'Richiedente' => $meta('cognome') . ' ' . $meta('nome'),
            'Email' => $email,
            'Categoria' => $meta('categoria_servizio'),
            'Servizio' => $meta('servizio'),
            'Dettagli' => $meta('dettagli'),
        );
    }

    $righe = array();
    foreach (array_filter($campi) as $etichetta => $valore) {
        $righe[] = $etichetta . ': ' . $valore;
    }
    // il tipo è registrato solo se la gestione in amministrazione è abilitata
    if (post_type_exists($post->post_type)) {
        $righe[] = '';
        $righe[] = admin_url('post.php?action=edit&post=' . $post->ID);
    }
    if ($limite_raggiunto) {
        $righe[] = '';
        $righe[] = 'ATTENZIONE: raggiunto il limite di notifiche. Per la prossima ora le nuove richieste vengono salvate senza inviare email.';
    }

    $headers = is_email($email) ? array('Reply-To: ' . $email) : array();
    dci_invia_email(dci_get_destinatari_email('email_notifiche_' . $post->post_type), $oggetto, $righe, $headers);
}
add_action('dci_invia_notifica', 'dci_invia_notifica', 10, 2);

/**
 * restituisce nome e indirizzo della sede scelta, letti dal sito e non dai dati ricevuti dal modulo
 * @param int $ufficio_id
 * @param string $nome
 * @return string vuoto se la sede non appartiene all'ufficio
 */
function dci_get_testo_sede($ufficio_id, $nome) {
    $request = new WP_REST_Request('GET');
    $request->set_param('id', $ufficio_id);
    foreach (dci_get_sedi_ufficio($request) as $sede) {
        $sede = (object) $sede;
        if ($sede->post_title === $nome) {
            return implode(', ', array_filter(array($sede->post_title, $sede->indirizzo)));
        }
    }
    return '';
}

/**
 * programma il riepilogo per il cittadino di un appuntamento o di una richiesta di assistenza, se l'opzione è abilitata
 * @param int $post_id
 * @return bool
 */
function dci_programma_riepilogo($post_id) {
    $email = dci_get_email_richiedente($post_id);
    if (!dci_get_option('riepilogo_' . get_post_type($post_id), 'servizi') || !is_email($email)) {
        return false;
    }

    // l'indirizzo non è verificato: il limite evita di usare i moduli per disturbare altre persone
    $chiave = 'dci_riepilogo_' . md5(strtolower($email));
    $inviati = (int) get_transient($chiave);
    if ($inviati >= 3) {
        return false;
    }
    set_transient($chiave, $inviati + 1, DAY_IN_SECONDS);

    return wp_schedule_single_event(time(), 'dci_invia_riepilogo', array($post_id)) === true;
}

function dci_get_email_richiedente($post_id) {
    $campo = get_post_type($post_id) === 'appuntamento' ? '_dci_appuntamento_email_richiedente' : '_dci_richiesta_assistenza_email';
    return dci_testo_email(get_post_meta($post_id, $campo, true));
}

/**
 * invia il riepilogo al cittadino: contiene solo dati del sito, mai testi scritti nel modulo
 * @param int $post_id
 */
function dci_invia_riepilogo($post_id) {
    if (get_post_type($post_id) === 'appuntamento') {
        $orario = explode('|', (string) get_post_meta($post_id, '_dci_appuntamento_orario', true));
        if (count($orario) !== 3) {
            return;
        }
        $oggetto = 'Riepilogo del tuo appuntamento';
        $introduzione = 'Il tuo appuntamento è confermato.';
        $chiusura = 'Per modificare o annullare l\'appuntamento contatta l\'ufficio.';
        $campi = array(
            'Data' => date_create($orario[1])->format('d/m/Y'),
            'Orario' => substr($orario[1], 11) . ' - ' . substr($orario[2], 11),
            'Ufficio' => get_post_field('post_title', $orario[0]),
            'Sede' => get_post_meta($post_id, '_dci_appuntamento_sede', true),
        );
    } else {
        // il nome del servizio arriva dal modulo: viene usato solo se corrisponde a un servizio pubblicato
        $servizio = dci_testo_email(get_post_meta($post_id, '_dci_richiesta_assistenza_servizio', true));
        $servizi = $servizio === '' ? array() : get_posts(array('post_type' => 'servizio', 'title' => $servizio, 'numberposts' => 1));
        $oggetto = 'Riepilogo della tua richiesta di assistenza';
        $introduzione = 'Abbiamo ricevuto la tua richiesta di assistenza.';
        $chiusura = 'Sarai ricontattato presto.';
        $campi = array(
            'Data' => get_the_date('d/m/Y H:i', $post_id),
            'Categoria' => get_post_meta($post_id, '_dci_richiesta_assistenza_categoria_servizio', true),
            'Servizio' => $servizi ? $servizi[0]->post_title : '',
        );
    }

    $righe = array($introduzione, '');
    foreach (array_filter($campi) as $etichetta => $valore) {
        $righe[] = $etichetta . ': ' . dci_testo_email($valore);
    }
    array_push($righe, '', $chiusura, 'Se non hai fatto tu questa richiesta, ignora il messaggio.', '', home_url('/'));

    dci_invia_email(dci_get_email_richiedente($post_id), $oggetto, $righe);
}
add_action('dci_invia_riepilogo', 'dci_invia_riepilogo');

/**
 * controllo quotidiano del report delle valutazioni
 */
function dci_programma_report_rating() {
    if (!wp_next_scheduled('dci_report_rating')) {
        $domani = new DateTimeImmutable('tomorrow 07:00', wp_timezone());
        wp_schedule_event($domani->getTimestamp(), 'daily', 'dci_report_rating');
    }
}
add_action('init', 'dci_programma_report_rating');

add_action('switch_theme', function () {
    wp_clear_scheduled_hook('dci_report_rating');
});

/**
 * invia il report dell'ultimo periodo concluso (giorno, settimana da lunedì, mese), una sola volta per periodo
 */
function dci_invia_report_rating() {
    $periodi = array(
        'giornaliero' => array('today', '-1 day'),
        'settimanale' => array('monday this week', '-1 week'),
        'mensile' => array('first day of this month midnight', '-1 month'),
    );
    $frequenza = dci_get_option('report_rating_frequenza', 'servizi');
    $destinatari = dci_get_destinatari_email('email_report_rating');

    if (!isset($periodi[$frequenza]) || !$destinatari) {
        delete_option('dci_report_rating_ultimo');
        return;
    }

    $fine = new DateTimeImmutable($periodi[$frequenza][0], wp_timezone());
    $al = $fine->format('Y-m-d');
    $dal = $fine->modify($periodi[$frequenza][1])->format('Y-m-d');

    $ultimo = get_option('dci_report_rating_ultimo');
    if ($ultimo && $ultimo['al'] >= $al) {
        return;
    }
    // recupera i periodi saltati (sito senza visite o invio non riuscito)
    if ($ultimo && $ultimo['frequenza'] === $frequenza && $ultimo['al'] < $dal) {
        $dal = $ultimo['al'];
    }

    $righe = dci_get_righe_report_rating($dal, $al);
    $oggetto = sprintf('Report %s valutazioni: dal %s al %s', $frequenza, date('d/m/Y', strtotime($dal)), date('d/m/Y', strtotime($al . ' -1 day')));

    if (!$righe || dci_invia_email($destinatari, $oggetto, $righe)) {
        update_option('dci_report_rating_ultimo', array('frequenza' => $frequenza, 'al' => $al), false);
    }
}
add_action('dci_report_rating', 'dci_invia_report_rating');

/**
 * testo del report delle valutazioni ricevute da $dal (compreso) a $al (escluso)
 * @param string $dal Y-m-d
 * @param string $al Y-m-d
 * @return array righe, vuoto se non ci sono valutazioni
 */
function dci_get_righe_report_rating($dal, $al) {
    $valutazioni = get_posts(array(
        'post_type' => 'rating',
        'post_status' => array('draft', 'publish'), // il modulo salva in bozza
        'numberposts' => -1,
        'update_post_term_cache' => false,
        'date_query' => array(
            array('after' => $dal . ' 00:00:00', 'inclusive' => true),
            array('before' => $al . ' 00:00:00'),
        ),
    ));

    $stelle = array(5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0);
    $pagine = array();
    $commenti = array();

    foreach ($valutazioni as $valutazione) {
        $voto = (int) get_post_meta($valutazione->ID, '_dci_rating_stelle', true);
        if (!isset($stelle[$voto])) {
            continue;
        }
        $stelle[$voto]++;
        $url = dci_testo_email(get_post_meta($valutazione->ID, '_dci_rating_url', true));
        $titolo = dci_testo_email($valutazione->post_title);
        $pagine[$url]['titolo'] = $titolo;
        $pagine[$url]['voti'][] = $voto;

        $commento = dci_testo_email(get_post_meta($valutazione->ID, '_dci_rating_risposta_aperta', true));
        if ($commento !== '') {
            $commenti[] = sprintf('- %d/5, %s: %s', $voto, $titolo, $commento);
        }
    }

    $totale = array_sum($stelle);
    if (!$totale) {
        return array();
    }

    $somma = 0;
    foreach ($stelle as $voto => $numero) {
        $somma += $voto * $numero;
    }

    $righe = array('Valutazioni ricevute: ' . $totale, 'Media: ' . number_format($somma / $totale, 1, ',', '') . ' su 5', '');
    foreach ($stelle as $voto => $numero) {
        $righe[] = 'Voto ' . $voto . ': ' . $numero;
    }

    $media = function ($pagina) {
        return array_sum($pagina['voti']) / count($pagina['voti']);
    };
    uasort($pagine, function ($a, $b) use ($media) {
        return $media($a) <=> $media($b);
    });
    $righe[] = '';
    $righe[] = 'Pagine con la media più bassa (massimo 20):';
    foreach (array_slice($pagine, 0, 20, true) as $url => $pagina) {
        $righe[] = sprintf('- %s su 5 (voti: %d) %s %s', number_format($media($pagina), 1, ',', ''), count($pagina['voti']), $pagina['titolo'], $url);
    }

    if ($commenti) {
        $righe[] = '';
        $righe[] = 'Commenti (' . count($commenti) . ', mostrati al massimo gli ultimi 50):';
        $righe = array_merge($righe, array_slice($commenti, 0, 50));
    }

    $righe[] = '';
    $righe[] = admin_url('edit.php?post_type=rating');

    return $righe;
}

/**
 * mostra sopra gli elenchi in amministrazione le impostazioni email che li riguardano
 */
function dci_mostra_riquadro_notifiche() {
    $schermata = get_current_screen();
    if ($schermata->base !== 'edit' || !in_array($schermata->post_type, array('appuntamento', 'richiesta_assistenza', 'rating'), true)) {
        return;
    }

    $tipo = $schermata->post_type;
    $elenco = function ($opzione) {
        return implode(', ', dci_get_destinatari_email($opzione)) ?: 'nessun destinatario, non viene inviato nulla';
    };
    if ($tipo === 'rating') {
        $righe = array(
            'Report delle valutazioni' => dci_get_option('report_rating_frequenza', 'servizi') ?: 'mai',
            'Destinatari del report' => $elenco('email_report_rating'),
        );
    } else {
        $righe = array(
            'Notifica a ogni nuova richiesta' => $elenco('email_notifiche_' . $tipo),
            'Riepilogo al cittadino' => dci_get_option('riepilogo_' . $tipo, 'servizi') ? 'attivo' : 'non attivo',
        );
    }

    echo '<div class="notice notice-info"><p><strong>Notifiche email</strong>';
    foreach ($righe as $etichetta => $valore) {
        echo '<br>' . esc_html($etichetta . ': ' . $valore);
    }
    if (current_user_can('manage_theme_options')) {
        echo '<br><a href="' . esc_url(admin_url('admin.php?page=servizi')) . '">Modifica in Configurazione &gt; Servizi</a>';
    }
    echo '</p></div>';
}
add_action('admin_notices', 'dci_mostra_riquadro_notifiche');
