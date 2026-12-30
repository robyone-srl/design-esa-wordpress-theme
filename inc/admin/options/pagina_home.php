<?php

function dci_register_pagina_home_options(){
    $prefix = '';

    /**
     * Opzioni Home
     */
    $args = array(
        'id'           => 'dci_options_home',
        'title'        => esc_html__( 'Home Page', 'design_comuni_italia' ),
        'object_types' => array( 'options-page' ),
        'option_key'   => 'homepage',
        'capability'    => 'manage_theme_options',
        'parent_slug'  => 'dci_options',
        'tab_group'    => 'dci_options',
        'tab_title'    => __('Home Page', "design_comuni_italia"),	);

    // 'tab_group' property is supported in > 2.4.0.
    if ( version_compare( CMB2_VERSION, '2.4.0' ) ) {
        $args['display_cb'] = 'dci_options_display_with_tabs';
    }

    $home_options = new_cmb2_box( $args );

    $home_options->add_field( array(
        'id' => $prefix . 'home_sections_title',
        'name'        => __( 'Sezioni', 'design_comuni_italia' ),
        'desc' => __( 'Configurazione delle sezioni della home' , 'design_comuni_italia' ),
        'type' => 'title',
    ) );

    $sezioni_group_id = $home_options->add_field( array(
        'id' => $prefix . 'home_sezioni',
        'type' => 'group',
        'desc' => __( 'Scegli quali sezioni mostrare nella home e in quale ordine. Le sezioni Hero, Notizie, Contenuti in evidenza, Eventi, Argomenti in evidenza, Siti tematici e Domande frequenti possono essere aggiunte più volte, ognuna con i propri dati; le altre vengono mostrate una volta sola.' , 'design_comuni_italia' ),
        'repeatable' => true,
        'options' => array(
            'group_title' => __( 'Sezione {#}', 'design_comuni_italia' ),
            'add_button' => __( 'Aggiungi una sezione', 'design_comuni_italia' ),
            'remove_button' => __( 'Rimuovi la sezione', 'design_comuni_italia' ),
            'sortable' => true,
            'closed' => true,
        ),
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'sezione',
        'name' => __( 'Sezione', 'design_comuni_italia' ),
        'type' => 'select',
        'show_option_none' => __( 'Scegli una sezione', 'design_comuni_italia' ),
        'options' => array(
            'hero' => 'Hero Copertina',
            'hero-chi-siamo' => 'Hero Chi siamo',
            'notizie' => 'Notizie',
            'contenuti-evidenza' => 'Contenuti in evidenza',
            'luoghi-evidenza' => 'Luoghi in evidenza',
            'calendario' => 'Eventi',
            'argomenti' => 'Argomenti in evidenza',
            'servizi-evidenza' => 'Servizi in evidenza',
            'siti-tematici' => 'Siti tematici',
            'domande-frequenti' => 'Domande frequenti in evidenza',
            'galleria-foto' => 'Galleria delle foto',
            'ricerca' => 'Ricerca e ricerche frequenti',
            'valuta-servizio' => 'Valutazione del servizio',
            'assistenza-contatti' => 'Assistenza e contatti'
        ),
    ) );

    $solo_notizie = array(
        'data-conditional-id' => $prefix . 'sezione',
        'data-conditional-value' => 'notizie',
    );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'titolo',
        'name' => __( 'Titolo', 'design_comuni_italia' ),
        'desc' => __( 'Se vuoto, viene usato il titolo predefinito della sezione' , 'design_comuni_italia' ),
        'type' => 'text',
        'attributes' => array(
            'data-conditional-id' => $prefix . 'sezione',
            'data-conditional-value' => 'hero hero-chi-siamo notizie contenuti-evidenza calendario argomenti siti-tematici domande-frequenti assistenza-contatti',
        ),
    ) );

    $solo_hero = array(
        'data-conditional-id' => $prefix . 'sezione',
        'data-conditional-value' => 'hero hero-chi-siamo',
    );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'immagine',
        'name' => __( 'Immagine di sfondo', 'design_comuni_italia' ),
        'desc' => __( 'L\'immagine che viene visualizzata come "copertina"' , 'design_comuni_italia' ),
        'type' => 'file',
        'query_args' => array(
            'type' => array(
                'image/*',
        )),
        'attributes' => $solo_hero,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'descrizione',
        'name' => __( 'Descrizione', 'design_comuni_italia' ),
        'type' => 'textarea',
        'attributes' => $solo_hero,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'pulsante_testo',
        'name' => __( 'Contenuto pulsante', 'design_comuni_italia' ),
        'type' => 'text',
        'attributes' => $solo_hero,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'pulsante_link',
        'name' => __( 'URL pulsante', 'design_comuni_italia' ),
        'type' => 'text',
        'attributes' => $solo_hero,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'allineamento',
        'name' => __( 'Allineamento', 'design_comuni_italia' ),
        'type' => 'select',
        'options' => array(
            'left' => __( 'Sinistra', 'design_comuni_italia' ),
            'center' => __( 'Centro', 'design_comuni_italia' ),
        ),
        'default' => 'left',
        'attributes' => $solo_hero,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'tipi_notizia',
        'name' => __( 'Tipi di notizia', 'design_comuni_italia' ),
        'desc' => __( 'Mostra solo le notizie dei tipi scelti. Se vuoto, vengono mostrate tutte' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options' => dci_get_terms_options('tipi_notizia'),
        'attributes' => $solo_notizie,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'notizia_evidenziata',
        'name' => __( 'Notizia in primo piano', 'design_comuni_italia' ),
        'desc' => __( 'Seleziona una notizia da mostrare in apertura della sezione' , 'design_comuni_italia' ),
        'type' => 'pw_select',
        'options_cb' => 'dci_get_saved_post_options',
        'attributes' => $solo_notizie + dci_get_ajax_search_attributes( array('notizia') ),
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'notizie_in_home',
        'name' => __( 'Numero notizie da mostrare', 'design_comuni_italia' ),
        'desc' => __( 'Seleziona il numero di notizie da mostrare in homepage (automatico, in base a data di pubblicazione decrescente)' , 'design_comuni_italia' ),
        'type' => 'select',
        'default' => '3',
        'options' => array(
            '0' => '0',
            '3' => '3',
            '6' => '6',
        ),
        'attributes' => $solo_notizie,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'giorni_per_filtro',
        'name' => __( 'Giorni da considerare come filtro novità', 'design_comuni_italia' ),
        'desc' => '<br>' . __( 'Se compilato con un numero di giorni maggiore di 0, verranno mostrate solo le notizie pubblicate da meno di X giorni dalla data odierna' , 'design_comuni_italia' ),
        'type' => 'text_small',
        'attributes' => $solo_notizie + array(
            'type' => 'number',
            'pattern' => '\d*',
            'min' => 0,
        ),
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'visualizzazione_notizie',
        'name' => __( 'Visualizzazione notizie', 'design_comuni_italia' ),
        'desc' => __( 'Scegli se mostrare le notizie nel modo classico (notizia in primo piano grande + card notizie appena sotto) oppure un carousel (presentazione di slide) con la notizia in primo piano e successivamente le ultime notizie' , 'design_comuni_italia' ),
        'type' => 'select',
        'options' => array(
            '' => __( 'Classica', 'design_comuni_italia' ),
            'carousel' => __( 'Carousel', 'design_comuni_italia' ),
        ),
        'attributes' => $solo_notizie,
    ) );

    $solo_eventi = array(
        'data-conditional-id' => $prefix . 'sezione',
        'data-conditional-value' => 'calendario',
    );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'tipi_evento',
        'name' => __( 'Tipi di evento', 'design_comuni_italia' ),
        'desc' => __( 'Mostra solo gli eventi dei tipi scelti. Se vuoto, vengono mostrati tutti' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options' => dci_get_terms_options('tipi_evento'),
        'attributes' => $solo_eventi,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'visualizzazione_eventi',
        'name' => __( 'Visualizzazione eventi', 'design_comuni_italia' ),
        'desc' => __( 'Scegli se mostrare i prossimi eventi organizzati per giorni o uno dopo l\'altro' , 'design_comuni_italia' ),
        'type' => 'select',
        'options' => array(
            '' => __( 'Per giorni', 'design_comuni_italia' ),
            'in-lista' => __( 'In lista, uno dopo l\'altro', 'design_comuni_italia' ),
        ),
        'attributes' => $solo_eventi,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'quanti_eventi_mostrare',
        'name' => __( 'Numero eventi da mostrare', 'design_comuni_italia' ),
        'desc' => __( 'Vale solo per la visualizzazione in lista' , 'design_comuni_italia' ),
        'type' => 'select',
        'default' => '3',
        'options' => array(
            '3' => '3',
            '6' => '6',
        ),
        'attributes' => $solo_eventi,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'siti_tematici',
        'name' => __( 'Siti tematici', 'design_comuni_italia' ),
        'desc' => __( 'Selezionare i siti tematici di cui visualizzare la card' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options_cb' => 'dci_get_saved_post_options',
        'attributes' => array(
            'data-conditional-id' => $prefix . 'sezione',
            'data-conditional-value' => 'siti-tematici',
        ) + dci_get_ajax_search_attributes( array('sito_tematico') ),
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'domande_frequenti',
        'name' => __( 'Domande frequenti', 'design_comuni_italia' ),
        'desc' => __( 'Selezionare le domande frequenti di cui visualizzare la card' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options_cb' => 'dci_get_saved_post_options',
        'attributes' => array(
            'data-conditional-id' => $prefix . 'sezione',
            'data-conditional-value' => 'domande-frequenti',
        ) + dci_get_ajax_search_attributes( array('domanda_frequente') ),
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'schede',
        'name' => __( 'Schede in evidenza', 'design_comuni_italia' ),
        'desc' => __( 'Cerca e seleziona contenuti (pagine, servizi, notizie, ...) e voci (categorie, tipologie, argomenti). Vengono mostrati nell\'ordine scelto' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options_cb' => 'dci_get_saved_post_options',
        'attributes' => array(
            'data-conditional-id' => $prefix . 'sezione',
            'data-conditional-value' => 'contenuti-evidenza',
        ) + dci_get_ajax_search_attributes(
            array_merge(array('evento','luogo','unita_organizzativa','documento_pubblico','servizio','notizia','dataset','page'), dci_procedure_attive() ? array('procedura') : array()),
            array('categorie_servizio', 'tipi_evento', 'tipi_notizia', 'tipi_luogo', 'tipi_unita_organizzativa', 'tipi_incarico', 'argomenti', 'tipi_documento')
        ),
    ) );

    $solo_argomenti = array(
        'data-conditional-id' => $prefix . 'sezione',
        'data-conditional-value' => 'argomenti',
    );
    $argomenti = dci_get_terms_options('argomenti');

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'argomenti',
        'name' => __( 'Argomenti in evidenza', 'design_comuni_italia' ),
        'desc' => __( 'Argomenti da mostrare con una card. I siti tematici e i contenuti della card si scelgono nella pagina di modifica dell\'argomento' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options' => $argomenti,
        'attributes' => $solo_argomenti,
    ) );

    $home_options->add_group_field( $sezioni_group_id, array(
        'id' => $prefix . 'argomenti_altri',
        'name' => __( 'Altri argomenti', 'design_comuni_italia' ),
        'desc' => __( 'Argomenti da mostrare solo come link, sotto le card' , 'design_comuni_italia' ),
        'type' => 'pw_multiselect',
        'options' => $argomenti,
        'attributes' => $solo_argomenti,
    ) );
}
