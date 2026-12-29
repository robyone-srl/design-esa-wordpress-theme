<?php

/**
 * Captcha interno dei moduli pubblici (prenotazione, assistenza, valutazioni), senza servizi esterni.
 * Prima dell'invio il browser cerca un numero che, unito a una sfida firmata dal sito, produce uno SHA-256
 * che inizia con DCI_CAPTCHA_BIT bit a zero: vedi solveCaptcha() in assets-src/js/utils.js.
 */

// shortcut: ferma i bot che non eseguono JavaScript, non quelli mirati; ogni bit in più raddoppia il calcolo
const DCI_CAPTCHA_BIT = 14;
const DCI_CAPTCHA_DURATA = 10 * MINUTE_IN_SECONDS;

add_action('rest_api_init', function () {
    register_rest_route('wp/v2', '/captcha/', array(
        'methods' => 'GET',
        'callback' => function () {
            $dati = bin2hex(random_bytes(12)) . '.' . time();
            $risposta = new WP_REST_Response(array(
                'sfida' => $dati . '.' . dci_firma_captcha($dati),
                'bit' => DCI_CAPTCHA_BIT,
            ));
            $risposta->header('Cache-Control', 'no-store');
            return $risposta;
        },
        'permission_callback' => '__return_true',
    ));
});

function dci_firma_captcha($dati) {
    return hash_hmac('sha256', 'dci_captcha' . $dati, wp_salt('nonce'));
}

/**
 * controlla una soluzione nella forma casuale.ora.firma.numero; ogni sfida vale una sola volta
 * @param string $soluzione
 * @return bool
 */
function dci_verifica_captcha($soluzione) {
    if (!preg_match('/^([0-9a-f]{24}\.(\d{1,12}))\.([0-9a-f]{64})\.\d{1,12}$/', $soluzione, $parti)) {
        return false;
    }
    list(, $dati, $ora, $firma) = $parti;
    if (!hash_equals(dci_firma_captcha($dati), $firma) || time() - (int) $ora > DCI_CAPTCHA_DURATA) {
        return false;
    }

    $inizio = hexdec(substr(hash('sha256', $soluzione), 0, 8));
    if ($inizio >> (32 - DCI_CAPTCHA_BIT) !== 0) {
        return false;
    }

    $chiave = 'dci_captcha_' . substr($dati, 0, 24);
    if (get_transient($chiave)) {
        return false;
    }
    set_transient($chiave, 1, DCI_CAPTCHA_DURATA + MINUTE_IN_SECONDS);
    return true;
}

/**
 * interrompe la richiesta ajax con un errore se il captcha non è superato
 */
function dci_controlla_captcha() {
    if (dci_verifica_captcha(sanitize_text_field(wp_unslash($_POST['captcha'] ?? '')))) {
        return;
    }

    echo json_encode(array(
        "success" => false,
        "error" => array(
            "code" => "captcha",
            "message" => "Verifica di sicurezza non riuscita. Riprova."
        )));
    wp_die();
}

/**
 * versione degli script dei moduli: cambia a ogni modifica, così il browser non usa copie vecchie
 * @param string $file nome del file in assets/js
 */
function dci_get_versione_script($file) {
    return filemtime(get_template_directory() . '/assets/js/' . $file);
}
