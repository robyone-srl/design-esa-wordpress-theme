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
        'desc' => __( 'Scegli quali sezioni mostrare nella home e in quale ordine. Le sezioni Hero, Notizie, Eventi, Siti tematici e Domande frequenti possono essere aggiunte più volte, ognuna con i propri dati; le altre vengono mostrate una volta sola.' , 'design_comuni_italia' ),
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
            'data-conditional-value' => 'hero hero-chi-siamo notizie calendario siti-tematici domande-frequenti assistenza-contatti',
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

    $home_options->add_field( array(
        'id' => $prefix . 'contenuti_evidenziati_title',
        'name'        => __( 'Sezione Contenuti in Evidenza', 'design_comuni_italia' ),
        'desc' => __( 'Configurazione Contenuti in Evidenza.' , 'design_comuni_italia' ),
        'type' => 'title',
    ) );

    
    
    /*
    $home_options->add_field( array(
		    'name'        => __('Schede in evidenza', 'design_comuni_italia'),
		    'desc' => __( 'Definisci il contenuto delle Schede in evidenza' , 'design_comuni_italia' ),
            'id' => $prefix . 'schede_evidenziate',
            'type'    => 'custom_attached_posts',
            'column'  => true, // Output in the admin post-listing as a custom column. https://github.com/CMB2/CMB2/wiki/Field-Parameters#column
            'options' => array(
                'show_thumbnails' => false, // Show thumbnails on the left
                'filter_boxes'    => true, // Show a text box for filtering the results
                'query_args'      => array(
                    'posts_per_page' => -1,
                    'post_type'      => array('evento','luogo','unita_organizzativa','documento_pubblico','servizio','notizia','dataset','page'),
                ), // override the get_posts args
            ),
            'attributes' => array(
                'data-max-items' => 6, //change the value here to how many posts may be attached.
            ),
        )
    );
    */
	
	$contents_group_id = $home_options->add_field( array(
        'id'           => $prefix . 'schede_evidenza',
        'type'        => 'group',
        'desc' => __( 'Ogni scheda di contenuto o tassonomia (categoria, tipologia, argomento, ...) viene riportato nello spazio In evidenza nella pagina iniziale' , 'design_comuni_italia' ),
		'before_group'     => '<div class="postbox cmb-row "><h3>Contenuti e voci in evidenza</h3></div>',
        'repeatable'  => true,
        'options'     => array(
            'group_title'   => __( 'Evidenza {#}', 'design_comuni_italia' ),
            'add_button'    => __( 'Aggiungi una scheda', 'design_comuni_italia' ),
            'remove_button' => __( 'Rimuovi la scheda', 'design_comuni_italia' ),
            'sortable'      => true,  // Allow changing the order of repeated groups.
        ),
    ) );
	
    $home_options->add_group_field( $contents_group_id, array(
        'id' => $prefix . 'tipo_evidenza',
        'name'        => __( 'Tipo di evidenza', 'design_comuni_italia' ),
        'desc' => __( 'Scegli se scegliere un contenuto o un termine di tassonomia' , 'design_comuni_italia' ),
        'type'    => 'select', // un radio perderebbe la scelta spostando le schede
        'options' => array(
            'content' => __( 'Contenuto', 'cmb2' ),
            'taxonomy_term'   => __( 'Termine tassonomia', 'cmb2' ),
        ),
        'default' => 'content',
    ) );

    $home_options->add_group_field( $contents_group_id, array(
        'id' => $prefix . 'termine_evidenza',
        'name'        => __( 'Termine di tassonomie', 'design_comuni_italia' ),
        'desc' => __( 'Puoi selezionare categorie, tipologie e altre liste da mettere in evidenza' , 'design_comuni_italia' ),
        'type'    => 'pw_select',
        'options' => dci_get_multi_taxonomies_terms_options(array('categorie_servizio', 'tipi_evento', 'tipi_notizia', 'tipi_luogo', 'tipi_unita_organizzativa', 'tipi_incarico', 'argomenti', 'tipi_documento')),
        'attributes' => array(
			'data-conditional-id'    => $prefix.'tipo_evidenza',
			'data-conditional-value' => "taxonomy_term",
        ),
    ) );
	
    $home_options->add_group_field( $contents_group_id, array(
       		'name'        => __('Contenuto', 'design_comuni_italia'),
		    'desc' => __( 'Definisci il contenuto da mettere in evidenza' , 'design_comuni_italia' ),
            'id' => $prefix . 'contenuto_evidenza',
            'type'    => 'pw_multiselect',
            'options_cb' => 'dci_get_saved_post_options',
            'attributes' => array(
                'data-maximum-selection-length' => 1,
                'data-conditional-id'    => $prefix.'tipo_evidenza',
                'data-conditional-value' => "content",
            ) + dci_get_ajax_search_attributes( array('evento','luogo','unita_organizzativa','documento_pubblico','servizio','notizia','dataset','page') ),
    ) );
	
    $home_options->add_group_field( $contents_group_id, array(
        'id' => $prefix . 'expiration',
        'name'        => __( 'Data fine', 'design_comuni_italia' ),
        'type' => 'text_date',
        'date_format' => 'd-m-Y',
        'data-datepicker' => json_encode( array(
            'yearRange' => '-100:+0',
        ) ),
    ) );

	/*
    $home_options->add_field( array(
		    'name'        => __('Schede di contenuti in evidenza', 'design_comuni_italia'),
		    'desc' => __( 'Definisci il contenuto delle Schede in evidenza' , 'design_comuni_italia' ),
            'id' => $prefix . 'schede_evidenziate',
            'type'    => 'custom_attached_posts',
            'column'  => true, // Output in the admin post-listing as a custom column. https://github.com/CMB2/CMB2/wiki/Field-Parameters#column
            'options' => array(
                'show_thumbnails' => false, // Show thumbnails on the left
                'filter_boxes'    => true, // Show a text box for filtering the results
                'query_args'      => array(
                    'posts_per_page' => -1,
                    'post_type'      => array('evento','luogo','unita_organizzativa','documento_pubblico','servizio','notizia','dataset','page'),
                ), // override the get_posts args
            ),
            'attributes' => array(
                'data-max-items' => 6, //change the value here to how many posts may be attached.
            ),
        )
    );
	*/
    
    //sezione Argomenti
    $home_options->add_field( array(
        'id' => $prefix . 'argomenti_title',
        'name'        => __( 'Sezione Argomenti', 'design_comuni_italia' ),
        'desc' => __( 'Gestione Argomenti mostrati in homepage.' , 'design_comuni_italia' ),
        'type' => 'title',
    ) );

    $argomenti_group_id = $home_options->add_field( array(
        'id'           => $prefix . 'argomenti_evidenziati_1',
        'type'        => 'group',
        'name'        => 'Argomenti in evidenza',
        'desc' => __( 'Definisci il contenuto delle Card degli argomenti' , 'design_comuni_italia' ),
        'repeatable'  => false,
        'options'     => array(
            'group_title'   => __( 'Argomento 1: ', 'design_comuni_italia' ),
            'closed' => true
        ),
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
        'id' => $prefix . 'argomento_1_argomento',
        'name'        => __( 'Argomento', 'design_comuni_italia' ),
        'desc' => __( 'Seleziona l\'Argomento' , 'design_comuni_italia' ),
        'type' => 'taxonomy_select',
        'taxonomy'=>'argomenti'
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
        'id' => $prefix . 'argomento_1_siti',
        'name'        => __( 'Siti Tematici ', 'design_comuni_italia' ),
        'desc' => __( 'Selezionare i siti tematici da inserire nella Card' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('sito_tematico'),
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
            'name' => __('<h5>Selezione contenuti</h5>', 'design_comuni_italia'),
            'desc' => __('Seleziona i contenuti da mostrare nella Card dell\'Argomento. ', 'design_comuni_italia'),
            'id' => $prefix . 'argomento_1_contenuti',
            'type'    => 'pw_multiselect',
            'options_cb' => 'dci_get_saved_post_options',
            'attributes' => dci_get_ajax_search_attributes( array('evento','luogo','unita_organizzativa','documento_pubblico','servizio','notizia') ),
        )
    );

    $argomenti_group_id = $home_options->add_field( array(
        'id'           => $prefix . 'argomenti_evidenziati_2',
        'type'        => 'group',
        'repeatable'  => false,
        'options'     => array(
            'group_title'   => __( 'Argomento 2: ', 'design_comuni_italia' ),
            'closed' => true
        ),
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
        'id' => $prefix . 'argomento_2_argomento',
        'name'        => __( 'Argomento', 'design_comuni_italia' ),
        'desc' => __( 'Seleziona l\'Argomento' , 'design_comuni_italia' ),
        'type' => 'taxonomy_select',
        'taxonomy'=>'argomenti'
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
        'id' => $prefix . 'argomento_2_siti',
        'name'        => __( 'Siti Tematici ', 'design_comuni_italia' ),
        'desc' => __( 'Selezionare i siti tematici da inserire nella Card' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('sito_tematico'),
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
            'name' => __('<h5>Selezione contenuti</h5>', 'design_comuni_italia'),
            'desc' => __('Seleziona i contenuti da mostrare nella Card dell\'Argomento. ', 'design_comuni_italia'),
            'id' => $prefix . 'argomento_2_contenuti',
            'type'    => 'pw_multiselect',
            'options_cb' => 'dci_get_saved_post_options',
            'attributes' => dci_get_ajax_search_attributes( array('evento','luogo','unita_organizzativa','documento_pubblico','servizio','notizia') ),
        )
    );

    $argomenti_group_id = $home_options->add_field( array(
        'id'           => $prefix . 'argomenti_evidenziati_3',
        'type'        => 'group',
        'repeatable'  => false,
        'options'     => array(
            'group_title'   => __( 'Argomento 3: ', 'design_comuni_italia' ),
            'closed' => true
        ),
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
        'id' => $prefix . 'argomento_3_argomento',
        'name'        => __( 'Argomento', 'design_comuni_italia' ),
        'desc' => __( 'Seleziona l\'Argomento' , 'design_comuni_italia' ),
        'type' => 'taxonomy_select',
        'taxonomy'=>'argomenti'
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
        'id' => $prefix . 'argomento_3_siti',
        'name'        => __( 'Siti Tematici', 'design_comuni_italia' ),
        'desc' => __( 'Selezionare i siti tematici da inserire nella Card' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('sito_tematico'),
    ) );
    $home_options->add_group_field( $argomenti_group_id, array(
            'name' => __('<h5>Selezione contenuti</h5>', 'design_comuni_italia'),
            'desc' => __('Seleziona i contenuti da mostrare nella Card dell\'Argomento. ', 'design_comuni_italia'),
            'id' => $prefix . 'argomento_3_contenuti',
            'type'    => 'pw_multiselect',
            'options_cb' => 'dci_get_saved_post_options',
            'attributes' => dci_get_ajax_search_attributes( array('evento','luogo','unita_organizzativa','documento_pubblico','servizio','notizia') ),
        )
    );

    $home_options->add_field( array(
        'id' => $prefix . 'argomenti_altri',
        'name'        => __( 'Altri argomenti', 'design_comuni_italia' ),
        'desc' => __( 'Seleziona altri Argomenti per i quali compariranno link in homepage.' , 'design_comuni_italia' ),
        'type'             => 'pw_multiselect',
        'options' => dci_get_terms_options('argomenti'),
        'show_option_none' => false,
        'remove_default' => 'true',
    ) );

}