<?php

/**
 * Estendo Wordpress Rest Api
 */
function dci_register_sedi_route() {
    register_rest_route('wp/v2', '/sedi/ufficio/', array(
        'methods' => 'GET',
        'callback' => 'dci_get_sedi_ufficio',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'dci_register_sedi_route');

/**
 * restituisce i luoghi che sono referenziati come sedi dell'Unità Organizzativa passata come parametro (id o title)
 * @param WP_REST_Request $request
 * @return array[]
 */
function dci_get_sedi_ufficio(WP_REST_Request $request) {

    $params = $request->get_params();
    if (array_key_exists('title', $params)) {
        $title = sanitize_text_field($params['title']);
        // get_page_by_title() è deprecata da WP 6.2 ed è vulnerabile a SQL injection
        // in versioni precedenti — sostituita con WP_Query
        $q = new WP_Query(array(
            'post_type'      => 'unita_organizzativa',
            'post_status'    => 'publish',
            'title'          => $title,
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'no_found_rows'  => true,
        ));
        if (empty($q->posts)) { return array(); }
        $id = absint($q->posts[0]);
    } elseif (array_key_exists('id', $params)) {
        $id = absint($params['id']);
    }

    if (!isset($id)) {
        return array(
            "error" => array(
                "code" =>  400,
                "message" => "Oops, qualcosa è andato storto!"
            ));
    }

    $sedi_ids = array();
    $sede_principale = dci_get_meta('sede_principale','_dci_unita_organizzativa_', $id);

    // sede che non è un luogo dell'ente: nome e indirizzo sono scritti nell'unità organizzativa
    $sede_custom = null;
    if (get_post_status($id) === 'publish' && dci_get_meta('is_sede_principale_esa','_dci_unita_organizzativa_', $id) === 'false') {
        $sede_principale = '';
        $sede_custom = array(
            'ID' => $id,
            'post_title' => dci_get_meta('nome_sede_principale_custom','_dci_unita_organizzativa_', $id),
            'indirizzo' => dci_get_meta('indirizzo_sede_principale_custom','_dci_unita_organizzativa_', $id),
            'apertura' => '',
            'identificativo' => '',
        );
    }

    if ($sede_principale != '') {
        $sedi_ids [] = $sede_principale;
    }

    $altre_sedi [] = dci_get_meta('altre_sedi_luoghi','_dci_unita_organizzativa_', $id);

    if (!empty($altre_sedi[0])) {
        foreach ($altre_sedi[0] as $sede) {
            if ($sede != $sede_principale) {
                $sedi_ids [] = $sede;
            }
        }
    }

    if (empty($sedi_ids)) { return $sede_custom ? array($sede_custom) : array(); }

    $sedi = array();

    $sedi = get_posts([
        'post_type' => 'luogo',
        'post_status' => 'publish',
        'numberposts' => -1,
        'post__in' => $sedi_ids,
        'orderby' => 'post__in'
    ]);

    foreach ($sedi as $sede) {
        $sede -> indirizzo = dci_get_indirizzo_luogo($sede ->ID);
        $sede -> apertura = dci_get_wysiwyg_field('orario_pubblico','_dci_luogo_', $sede ->ID);
        $sede -> identificativo = dci_get_meta('id','_dci_luogo_', $sede ->ID);
    }

    if ($sede_custom) {
        array_unshift($sedi, $sede_custom);
    }

    return $sedi;
}

/**
 * restituisce l'indirizzo di un luogo; se il luogo fa parte di un altro, l'indirizzo è quello del luogo principale
 * @param int $luogo_id
 * @return string
 */
function dci_get_indirizzo_luogo($luogo_id) {
    $visitati = array($luogo_id);
    while (($padre = dci_get_meta('childof','_dci_luogo_', $luogo_id)) && !in_array($padre, $visitati)) {
        $luogo_id = $visitati[] = $padre;
    }
    return dci_get_meta('indirizzo','_dci_luogo_', $luogo_id);
}


/**
 * Estendo Wordpress Rest Api
 */
function dci_register_servizi_ufficio_route() {
    register_rest_route('wp/v2', '/servizi/ufficio/', array(
        'methods' => 'GET',
        'callback' => 'dci_get_servizi_ufficio',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'dci_register_servizi_ufficio_route');

/**
 * restituisce i servizi che sono disponibili presso l'Unità Organizzativa passata come parametro (id o title)
 * e i motivi di appuntamento aggiuntivi
 * @param WP_REST_Request $request
 * @return array[]
 */
function dci_get_servizi_ufficio(WP_REST_Request $request) {

    $params = $request->get_params();
    if (array_key_exists('title', $params)) {
        $title = sanitize_text_field($params['title']);
        $q = new WP_Query(array(
            'post_type'      => 'unita_organizzativa',
            'post_status'    => 'publish',
            'title'          => $title,
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'no_found_rows'  => true,
        ));
        if (empty($q->posts)) { return array(); }
        $id = absint($q->posts[0]);
    } elseif (array_key_exists('id', $params)) {
        $id = absint($params['id']);
    }

    if (!isset($id)) {
        return array(
            "error" => array(
                "code" =>  400,
                "message" => "Oops, qualcosa è andato storto!"
            ));
    }

    $servizi_ids = array();
    $servizi_ids = dci_get_meta('elenco_servizi_offerti','_dci_unita_organizzativa_', $id);

    $servizi = array();

    if (!empty($servizi_ids)) {
        $servizi = get_posts([
            'post_type' => 'servizio',
            'post_status' => 'publish',
            'numberposts' => -1,
            'post__in' => $servizi_ids,
            'orderby' => 'post__in'
        ]);
    }

    if (dci_is_ufficio_valido($id)) {
        foreach (dci_get_motivi_appuntamento($id) as $i => $motivo) {
            $servizi[] = array('ID' => 'motivo-' . $i, 'post_title' => $motivo);
        }
    }

    return $servizi;
}


/**
 * enqueue script dci-rating
 */
function dci_enqueue_dci_rating_script() {
    wp_enqueue_script( 'dci-utils', get_template_directory_uri() . '/assets/js/utils.js', array(), dci_get_versione_script('utils.js'), true);
    wp_enqueue_script( 'dci-rating', get_template_directory_uri() . '/assets/js/rating.js', array('jquery'), dci_get_versione_script('rating.js'), true );
    $variables = array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce('dci_ajax_public')
    );
    wp_localize_script('dci-rating', "data_rating", $variables);
}
add_action( 'wp_enqueue_scripts', 'dci_enqueue_dci_rating_script' );

/**
 * crea contenuto di tipo Rating
 */
function dci_save_rating(){

    check_ajax_referer('dci_ajax_public', 'nonce');
    dci_controlla_captcha();

    $params = json_decode(json_encode($_POST), true);

    if((array_key_exists("title", $params)) && ($params['title']!= null)) {
        $postId = wp_insert_post(array(
            'post_type' => 'rating',
            'post_title' =>  htmlspecialchars($params['title'])
        ));
    }

    if($postId == 0) {
        echo json_encode(array(
            "success" => false,
            "error" => array(
                "code" =>  400,
                "message" => "Oops, qualcosa è andato storto!"
            )));
        wp_die();
    }

    if(array_key_exists("star", $params) && $params['star'] != "null") {
        wp_set_object_terms($postId, $params['star'], "stars");
        update_post_meta($postId, '_dci_rating_stelle',  htmlspecialchars($params['star']));
    }

    if(array_key_exists("radioResponse", $params) && $params['radioResponse'] != "null") {
        update_post_meta($postId, '_dci_rating_risposta_chiusa',  htmlspecialchars($params['radioResponse']));
    }

    if(array_key_exists("freeText", $params) && $params['freeText'] != "null") {
        update_post_meta($postId, '_dci_rating_risposta_aperta',  htmlspecialchars($params['freeText']));
    }

    if(array_key_exists("page", $params) && $params['page'] != "null") {
        update_post_meta($postId, '_dci_rating_url',  $params['page']);
        wp_set_object_terms($postId, $params['page'], "page_urls");
    }

    echo json_encode(array(
        "success" => true,
        "rating" => array(
            "id" => $postId)
    ));
    wp_die();
}
add_action("wp_ajax_save_rating" , "dci_save_rating");
add_action("wp_ajax_nopriv_save_rating" , "dci_save_rating");


/**
 * restituisce l'indirizzo dell'informativa privacy del modulo di assistenza: quella scelta in Configurazione > Servizi
 * oppure la pagina privacy di WordPress
 * @return string vuoto se nessuna delle due è pubblicata
 */
function dci_get_url_informativa_assistenza() {
    $id = absint(dci_get_option('privacy_richiesta_assistenza', 'servizi'));
    return $id && get_post_status($id) === 'publish' ? get_permalink($id) : get_privacy_policy_url();
}

/**
 * crea contenuto di tipo Richiesta Assistenza
 */
function dci_save_richiesta_assistenza(){

    check_ajax_referer('dci_ajax_public', 'nonce');
    dci_controlla_captcha();

    $params = json_decode(json_encode($_POST), true);

    date_default_timezone_set('Europe/Rome');
    $start = date('Y-m-d H:i:s');
    $timestamp = date_create($start,new DateTimeZone('Z'))->format('Y-m-d\TH:i:s.ve');

    if(array_key_exists("nome", $params) && array_key_exists("cognome", $params) && array_key_exists("email", $params) && array_key_exists("servizio", $params) ) {
        $ticket_title = 'ticket_'.$timestamp;
        $postId = wp_insert_post(array(
            'post_type' => 'richiesta_assistenza',
            'post_title' =>  $ticket_title
        ));
    }

    if($postId == 0) {
        echo json_encode(array(
            "success" => false,
            "error" => array(
                "code" =>  400,
                "message" => "Oops, qualcosa è andato storto!"
            )));
        wp_die();
    }

    if(array_key_exists("nome", $params) && $params['nome'] != "null") {
        update_post_meta($postId, '_dci_richiesta_assistenza_nome',  htmlspecialchars($params['nome']));
    }

    if(array_key_exists("cognome", $params) && $params['cognome'] != "null") {
        update_post_meta($postId, '_dci_richiesta_assistenza_cognome',  htmlspecialchars($params['cognome']));
    }

    if(array_key_exists("email", $params) && $params['email'] != "null") {
        update_post_meta($postId, '_dci_richiesta_assistenza_email',  htmlspecialchars($params['email']));
    }

    if(array_key_exists("categoria_servizio", $params) && $params['categoria_servizio'] != "null") {
        $categoria = get_term_by('term_id', $params['categoria_servizio'], 'categorie_servizio');
        update_post_meta($postId, '_dci_richiesta_assistenza_categoria_servizio', $categoria ? $categoria->name : 'Altro' );
    }

    if(array_key_exists("servizio", $params) && $params['servizio'] != "null") {
        update_post_meta($postId, '_dci_richiesta_assistenza_servizio',  htmlspecialchars($params['servizio']));
    }

    if(array_key_exists("dettagli", $params) && $params['dettagli'] != "null") {
        update_post_meta($postId, '_dci_richiesta_assistenza_dettagli',  htmlspecialchars($params['dettagli']));
    }

    dci_programma_notifica($postId);
    $riepilogo = dci_programma_riepilogo($postId);

    echo json_encode(array(
        "success" => true,
        "riepilogo" => $riepilogo,
        "richiesta_assistenza" => array(
            "id" => $postId),
        "title" => $ticket_title
    ));
    wp_die();
}
add_action("wp_ajax_save_richiesta_assistenza" , "dci_save_richiesta_assistenza");
add_action("wp_ajax_nopriv_save_richiesta_assistenza" , "dci_save_richiesta_assistenza");

/**
 * crea contenuto di tipo Appuntamento
 */
function dci_save_appuntamento(){

    check_ajax_referer('dci_ajax_public', 'nonce');
    dci_controlla_captcha();

    $params = json_decode(json_encode($_POST), true);

    date_default_timezone_set('Europe/Rome');
    $data = date('Y-m-d\TH:i:s');

    if(array_key_exists("name", $params) && array_key_exists("email", $params) &&  array_key_exists("surname", $params) && array_key_exists("moreDetails", $params) && array_key_exists("service", $params)  && array_key_exists("office", $params) ) {

        $appuntamento_title = $params['surname'].' '.$params['name'].'';

        $ufficio = json_decode(wp_unslash($params['office']), true);
        $orario = json_decode(wp_unslash($params['appointment'] ?? ''), true);
        $servizio = json_decode(wp_unslash($params['service']), true);
        $sede = json_decode(wp_unslash($params['place'] ?? ''), true);

        $postId = dci_prenota_appuntamento(array(
            'ufficio_id' => absint($ufficio['id'] ?? 0),
            'inizio' => sanitize_text_field($orario['startDate'] ?? ''),
            'fine' => sanitize_text_field($orario['endDate'] ?? ''),
            'sede' => sanitize_text_field($sede['nome'] ?? ''),
            'servizio' => sanitize_text_field($servizio['name'] ?? ''),
            'nome' => wp_unslash($params['name']),
            'cognome' => wp_unslash($params['surname']),
            'email' => sanitize_email(wp_unslash($params['email'])),
            'dettagli' => sanitize_textarea_field(wp_unslash($params['moreDetails'])),
        ));

        if (is_wp_error($postId)) {
            echo json_encode(array(
                "success" => false,
                "error" => array(
                    "code" => $postId->get_error_code(),
                    "message" => $postId->get_error_message()
                )));
            wp_die();
        }
    }

    if(empty($postId)) {
        echo json_encode(array(
            "success" => false,
            "error" => array(
                "code" =>  400,
                "message" => "Oops, qualcosa è andato storto!"
            )));
        wp_die();
    }

    update_post_meta($postId, '_dci_appuntamento_data_ora_prenotazione',  $data);

    if(array_key_exists("email", $params) && $params['email'] != "null") {
        update_post_meta($postId, '_dci_appuntamento_email_richiedente',  htmlspecialchars($params['email']));
    }

    if(array_key_exists("moreDetails", $params) && $params['moreDetails'] != "null") {
        update_post_meta($postId, '_dci_appuntamento_dettaglio_richiesta',  htmlspecialchars($params['moreDetails']));
    }

    if(array_key_exists("service", $params) && $params['service'] != "null") {
        $service_obj = json_decode(wp_unslash($params['service']), true);
        //$service_id = $service_obj['id'];
        update_post_meta($postId, '_dci_appuntamento_servizio', sanitize_text_field($service_obj['name']));
    }

    if(array_key_exists("office", $params) && $params['office'] != "null") {
        $office_obj = json_decode(wp_unslash($params['office']), true);
        //$office_id = $office_obj['id'];
        update_post_meta($postId, '_dci_appuntamento_unita_organizzativa', sanitize_text_field($office_obj['name']));
    }

    if(array_key_exists("appointment", $params) && $params['appointment'] != "null") {

        $appointment_obj = json_decode(wp_unslash($params['appointment']), true);
        $startDate = $appointment_obj['startDate'];
        $endDate = $appointment_obj['endDate'];

        update_post_meta($postId, '_dci_appuntamento_data_ora_inizio_appuntamento', sanitize_text_field($startDate));
        update_post_meta($postId, '_dci_appuntamento_data_ora_fine_appuntamento', sanitize_text_field($endDate));
    }

    update_post_meta($postId, '_dci_appuntamento_sede', wp_slash(dci_get_testo_sede(absint($ufficio['id']), $sede['nome'] ?? '')));

    dci_programma_notifica($postId);
    $riepilogo = dci_programma_riepilogo($postId);

    echo json_encode(array(
        "success" => true,
        "riepilogo" => $riepilogo,
        "message" => 'Contenuto creato con successo: '.$postId,
        "appuntamento" => array(
            "id" => $postId),
        "title" => $appuntamento_title
    ));
    wp_die();
}
add_action("wp_ajax_save_appuntamento" , "dci_save_appuntamento");
add_action("wp_ajax_nopriv_save_appuntamento" , "dci_save_appuntamento");