<?php

/**
 * Definisce la tassonomia Argomenti
 */
add_action( 'init', 'dci_register_taxonomy_argomenti', -10 );
function dci_register_taxonomy_argomenti() {

    //TASSONOMIA ARGOMENTI
     $labels = array(
        'name'              => _x( 'Argomenti', 'taxonomy general name', 'design_comuni_italia' ),
        'singular_name'     => _x( 'Argomento', 'taxonomy singular name', 'design_comuni_italia' ),
        'search_items'      => __( 'Cerca Argomento', 'design_comuni_italia' ),
        'all_items'         => __( 'Tutti gli Argomenti', 'design_comuni_italia' ),
        'edit_item'         => __( 'Modifica Argomento', 'design_comuni_italia' ),
        'update_item'       => __( 'Aggiorna Argomento', 'design_comuni_italia' ),
        'add_new_item'      => __( 'Aggiungi un Argomento', 'design_comuni_italia' ),
        'new_item_name'     => __( 'Nuovo Argomento', 'design_comuni_italia' ),
        'menu_name'         => __( 'Argomenti', 'design_comuni_italia' ),
    );
    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'show_in_nav_menus' => true,
        'rewrite'           => array( 'slug' => 'argomento' ),
        'capabilities'      => array(
            'manage_terms'  => 'manage_argomenti',
            'edit_terms'    => 'edit_argomenti',
            'delete_terms'  => 'delete_argomenti',
            'assign_terms'  => 'assign_argomenti'
        )
    );
    register_taxonomy( 'argomenti',dci_get_tipologie_related_to_taxonomy('argomenti'), $args );
}

add_action( 'cmb2_admin_init', 'dci_register_taxonomy_metabox' );
/**
 * Hook in and add a metabox to add fields to taxonomy terms
 */
function dci_register_taxonomy_metabox() {
    $prefix = 'dci_term_';

    /**
     * Metabox to add fields to categories and tags
     */
    $cmb_term = new_cmb2_box( array(
        'id'               => $prefix . 'edit',
        'title'            => __( 'Personalizzazione <b>pagina Argomento</b>' , 'design_comuni_italia' ), // Doesn't output for term boxes
        'object_types'     => array( 'term' ), // Tells CMB2 to use term_meta vs post_meta
        'taxonomies'       => array( 'argomenti' ), // Tells CMB2 which taxonomies should have these fields
        // 'new_term_section' => true, // Will display in the "Add New Category" section
        'context' => 'normal',
        'priority' => 'high',
    ) );


    $cmb_term->add_field( array(
        'name' => __( 'Immagine', 'design_comuni_italia' ),
        'desc' => __( 'Immagine principale argomento (decorativa)', 'design_comuni_italia' ),
        'id'   => $prefix . 'immagine',
        'type' => 'file',
        'query_args' => array( 'type' => 'image' ), // Only images attachment
    ) );

    $cmb_term->add_field( array(
        'id' => $prefix . 'area_appartenenza',
        'name'    => __( 'Area di appartenenza'  , 'design_comuni_italia' ),
        'desc' => __( 'Aree Amministrative responsabili di questo argomento' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('unita_organizzativa'),
    ) );
    $cmb_term->add_field( array(
        'id' => $prefix . 'post_view_arg',
        'name'    =>'Visualizzazione contenuti',
        'desc' => 'Scegli come visualizzare i contenuti dentro la pagina dell\'argomento:</br> 
                    <b>Globale</b>: considera il valore impostato in <i>Configurazione > Argomenti</i>,</br>
                    <b>Classica</b>: ogni tipo di contenuto viene visualizzato indipendentemente,</br>
                    <b>Ricerca</b>: i contenuti vengono ragruppati insieme (escluse notizie, eventi e domande frequenti)</br> con la possibilit&aacute; di filtrare per tipo.',
        'type'    => 'radio_inline',
        'options' => [
            'base' => 'Globale',
            'classic' => "Classica",
            'search' => "Ricerca"
        ],
        'default' => 'base'
    ) );
    $cmb_term->add_field( array(
        'id' => $prefix . 'siti_card',
        'name' => __( 'Siti tematici nella card', 'design_comuni_italia' ),
        'desc' => __( 'Siti tematici da mostrare nella card dell\'argomento in homepage' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options_cb' => 'dci_get_saved_post_options',
        'attributes' => dci_get_ajax_search_attributes( array('sito_tematico') ),
    ) );
    $cmb_term->add_field( array(
        'id' => $prefix . 'contenuti_card',
        'name' => __( 'Contenuti nella card', 'design_comuni_italia' ),
        'desc' => __( 'Contenuti da mostrare nella card dell\'argomento in homepage. Se non scegli né siti né contenuti, vengono mostrati i 3 contenuti più recenti dell\'argomento' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options_cb' => 'dci_get_saved_post_options',
        'attributes' => dci_get_ajax_search_attributes( array('evento','luogo','unita_organizzativa','documento_pubblico','servizio','notizia') ),
    ) );
}

/**
 * Vecchia home: da eliminare, vedi dci_converti_home_sezioni().
 * Copia una sola volta, dentro gli argomenti, i siti e i contenuti delle card prima scelti in Configurazione > Home Page
 */
add_action( 'init', 'dci_copia_card_argomenti' );
function dci_copia_card_argomenti() {
    if ( get_option( 'dci_card_argomenti_copiate' ) ) {
        return;
    }

    foreach ( array( 1, 2, 3 ) as $n ) {
        $card = dci_get_option( 'argomenti_evidenziati_' . $n, 'homepage' )[0] ?? array();
        $argomento = get_term_by( 'slug', $card['argomento_' . $n . '_argomento'] ?? '', 'argomenti' );
        if ( ! $argomento ) {
            continue;
        }

        foreach ( array( 'siti', 'contenuti' ) as $campo ) {
            if ( ! empty( $card['argomento_' . $n . '_' . $campo] ) ) {
                add_term_meta( $argomento->term_id, 'dci_term_' . $campo . '_card', $card['argomento_' . $n . '_' . $campo], true );
            }
        }
    }

    update_option( 'dci_card_argomenti_copiate', 1 );
}

add_action('current_screen', 'dci_current_screen_callback');
function dci_current_screen_callback($screen) {
    // Put some checks and balances in place to only replace where and when we need to
    if(
        is_object($screen) && ($screen->base==='edit-tags' || $screen->base==='term') &&
        $screen->taxonomy==='argomenti'){
        add_filter( 'gettext', 'dci_change_argomenti_labels', 99, 3 );
    }
}

function dci_change_argomenti_labels($translated_text, $untranslated_text, $domain){

    if(stripos( $untranslated_text, 'description' )!== FALSE ){
        $translated_text = str_ireplace('Description', 'Descrizione', $untranslated_text);
    }

    return $translated_text;
}

