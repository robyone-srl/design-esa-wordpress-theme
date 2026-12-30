<?php

/**
 * Definisce post type procedura (Come fare per).
 * Il file viene incluso solo se le procedure sono abilitate in Configurazione > Procedure
 */
add_action( 'init', 'dci_register_post_type_procedura');
function dci_register_post_type_procedura() {

    /** procedura **/
    $labels = array(
        'name'                  => _x( 'Come fare per', 'Post Type General Name', 'design_comuni_italia' ),
        'singular_name'         => _x( 'Come fare per', 'Post Type Singular Name', 'design_comuni_italia' ),
        'add_new'               => _x( 'Aggiungi un nuovo Come fare per', 'Post Type Singular Name', 'design_comuni_italia' ),
        'add_new_item'          => _x( 'Aggiungi un nuovo elemento', 'Post Type Singular Name', 'design_comuni_italia' ),
        'featured_image'        => __( 'Logo Identificativo della procedura', 'design_comuni_italia' ),
        'edit_item'             => _x( 'Modifica la procedura', 'Post Type Singular Name', 'design_comuni_italia' ),
        'view_item'             => _x( 'Visualizza la procedura', 'Post Type Singular Name', 'design_comuni_italia' ),
    );
    $args = array(
        'label'                 => __( 'Procedura', 'design_comuni_italia' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor' , 'thumbnail' ),
        'taxonomies'            => array( 'argomenti' ),
        'hierarchical'          => false,
        'public'                => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-list-view',
        'has_archive'           => false,
        'rewrite'               => array('slug' => 'procedura', 'with_front' => false),
        'capability_type'       => array('procedura', 'procedure'),
        'map_meta_cap'          => true,
        'description'           => __( "Descrizione", 'design_comuni_italia' ),
    );
    register_post_type( 'procedura', $args );

    remove_post_type_support( 'procedura', 'editor');
}

/**
 * Aggiungo label sotto il titolo
 */
add_action( 'edit_form_after_title', 'dci_procedura_add_content_after_title' );
function dci_procedura_add_content_after_title($post) {
    if($post->post_type == "procedura")
        _e('<span><i>il <b>Titolo</b> è il <b>Nome della procedura</b>.</i></span><br><br>', 'design_comuni_italia' );
}

/**
 * Crea i metabox del post type procedura
 */
add_action( 'cmb2_admin_init', 'dci_add_procedura_metaboxes' );
function dci_add_procedura_metaboxes() {
    $prefix = '_dci_procedura_';

    // Intestazione
    $cmb_procedura_int = new_cmb2_box( array(
        'id'           => $prefix . 'box_procedura_int',
        'title'        => 'Intestazione',
        'object_types' => array( 'procedura' ),
        'context'      => 'normal',
        'priority'     => 'high',
    ) );
    $cmb_procedura_int->add_field( array(
        'id'            => $prefix . 'descrizione_breve',
        'name'          => 'Descrizione breve *',
        'desc'          => 'Sintetica descrizione della procedura (meno di 255 caratteri)',
        'type'          => 'textarea',
        'attributes'    => array(
            'maxlength' => '255',
            'required'  => 'required'
        ),
    ) );

    //argomenti
    $cmb_argomenti = new_cmb2_box( array(
        'id'           => $prefix . 'box_argomenti',
        'title'        => __( 'Argomenti', 'design_comuni_italia' ),
        'object_types' => array( 'procedura' ),
        'context'      => 'side',
        'priority'     => 'high',
    ) );
    $cmb_argomenti->add_field( array(
        'id'                => $prefix . 'argomenti',
        'type'              => 'taxonomy_multicheck_hierarchical',
        'taxonomy'          => 'argomenti',
        'show_option_none'  => false,
        'remove_default'    => 'true',
    ) );

    //corpo
    $cmb_procedura_body = new_cmb2_box( array(
        'id'           => $prefix . 'box_procedura_body',
        'title'        => 'Cos\'è',
        'object_types' => array( 'procedura' ),
        'context'      => 'normal',
        'priority'     => 'high',
    ) );
    $cmb_procedura_body->add_field( array(
        'id'        => $prefix . 'descrizione_estesa',
        'name'      => 'Panoramica',
        'desc'      => 'Descrizione estesa e completa della procedura.' ,
        'type'      => 'wysiwyg',
        'options'   => array(
            'media_buttons' => false, // show insert/upload button(s)
            'textarea_rows' => 10, // rows="..."
            'teeny'         => false, // output the minimal editor config used in Press This
        ),
    ) );

    $cmb_procedura_body->add_field( array(
        'id'         => $prefix . 'a_chi_e_rivolto',
        'name'       => 'A chi è rivolto',
        'desc'       => 'Descrizione testuale dei principali destinatari della procedura',
        'type'       => 'wysiwyg',
        'options'    => array(
            'media_buttons' => false, // show insert/upload button(s)
            'textarea_rows' => 10, // rows="..."
            'teeny' => false, // output the minimal editor config used in Press This
        ),
    ) );

    //Come fare
    $cmb_cosa_serve= new_cmb2_box( array(
        'id'           => $prefix . 'box_cosa_serve',
        'title'        => 'Come fare',
        'object_types' => array( 'procedura' ),
        'context'      => 'normal',
        'priority'     => 'high',
    ) );

    $cmb_cosa_serve->add_field( array(
        'id'         => $prefix . 'cosa_serve_introduzione',
        'name'       => 'Come fare (testo introduttivo)',
        'desc'       => 'es: "Per attivare il servizio bisogna prima compilare il modulo on line oppure stampare e compilare il modulo cartaceo che trovi nella sezione documenti di questa pagina. [Vai alla sezione documenti]" Per creare un link mediante ancora inserisci #included-documents come valore del link.',
        'type'       => 'wysiwyg',
        'options'    => array(
            'media_buttons' => false, // show insert/upload button(s)
            'textarea_rows' => 10, // rows="..."
            'teeny'         => false, // output the minimal editor config used in Press This
        ),
    ) );
    $cmb_cosa_serve->add_field( array(
        'id'         => $prefix . 'come_fare_list',
        'name'       => __( 'Come fare (lista)', 'design_comuni_italia' ),
        'desc'       => __( 'la lista dei passaggi da fare' , 'design_comuni_italia' ),
        'type'       => 'textarea',
        'repeatable' => true
    ) );

    $group_field_id = $cmb_cosa_serve->add_field( array(
        'id'          => $prefix . 'fasi_raggruppate',
        'name'        => 'Lista delle fasi',
        'desc'        => 'Seleziona e configura le fasi della procedura.',
        'type'        => 'group',
        'options'     => array(
            'group_title'    => __( 'Fase {#}', 'design_comuni_italia' ),
            'add_button'     => __( 'Aggiungi Fase', 'design_comuni_italia' ),
            'remove_button'  => __( 'Rimuovi Fase', 'design_comuni_italia' ),
            'sortable'       => true,
            'closed'         => false,
        ),
    ) );

    $cmb_cosa_serve->add_group_field( $group_field_id, array(
        'id'          => 'fase_selezionata',
        'name'        => 'Fase della procedura',
        'desc'        => 'Seleziona la fase specifica. <br><a href="post-new.php?post_type=fase">Inserisci Fase</a>',
        'type'        => 'pw_select',
        'options'     => dci_get_posts_options('fase'),
        'attributes'  => array(
            'placeholder' => __( 'Seleziona una fase', 'design_comuni_italia')
        ),
    ) );

    $cmb_cosa_serve->add_group_field( $group_field_id, array(
        'id'          => 'type_date',
        'name'        => 'Tipo di data per la scadenza delle attività',
        'type' => 'radio',
        'show_option_none' => false,
        'default'     => 'days',
        'options'          => array(
            'days'   => __( 'Scadenza per giorni', 'cmb2' ),
            'calendar' => __( 'Scadenza per calendario', 'cmb2' ),
        ),
    ) );

    $cmb_cosa_serve->add_group_field( $group_field_id, array(
        'name'       => 'Data di scadenza dell\'attività',
        'desc'       => 'Scadenza dell\'attività',
        'id'         => 'scadenza_fase',
        'type'       => 'text_date',
        'date_format' => 'd-m-Y',
        'attributes' => array(
            'data-conditional-id' => 'type_date',
            'data-conditional-value'  => 'calendar',
        ),
    ) );

    $cmb_cosa_serve->add_group_field( $group_field_id, array(
        'id'          => 'count_giorni',
        'name'        => 'Durata prevista per l\'esecuzione dell\'attività (in giorni)',
        'desc'        => 'Aggiungi termine in giorni (non verrà mostrato se vuoto)',
        'type' => 'text_small',
        'attributes' => array(
            'type' => 'number',
            'data-conditional-id' => 'type_date',
            'data-conditional-value'  => 'days',
        ),
    ) );

    $cmb_cosa_serve->add_group_field( $group_field_id, array(
        'id'          => 'type_count_giorni',
        'name'        => 'Riferimento per il calcolo dei giorni della durata',
        'desc'        => 'Verrà mostrata di fianco ai giorni qualora compilati',
        'type' => 'radio',
        'show_option_none' => false,
        'options'          => array(
            'fase' => __( 'Termine dalla fase precedente', 'cmb2' ),
            'totale'   => __( 'Inizio della procedura', 'cmb2' ),
        ),
        'attributes' => array(
            'data-conditional-id' => 'type_date',
            'data-conditional-value'  => 'days',
        ),
    ) );

    //Ulteriori info
    $cmb_informazioni = new_cmb2_box( array(
        'id'           => $prefix . 'box_informazioni',
        'title'        => 'Informazioni',
        'object_types' => array( 'procedura' ),
        'context'      => 'normal',
        'priority'     => 'high',
    ) );

    $cmb_informazioni->add_field( array(
        'id'         => $prefix . 'ulteriori_informazioni',
        'name'       => 'Ulteriori informazioni',
        'desc'       => 'Eventuali link a pagine web, siti, servizi esterni all\'ambito dell\'ente utili',
        'type'       => 'wysiwyg',
        'options' => array(
            'media_buttons' => false, // show insert/upload button(s)
            'textarea_rows' => 10, // rows="..."
            'teeny' => false, // output the minimal editor config used in Press This
        ),
    ) );

    //Servizi inclusi
    $cmb_informazioni->add_field( array(
        'id' => $prefix . 'servizi_inclusi',
        'name'    => __( 'Servizi inclusi ', 'design_comuni_italia' ),
        'desc' => __( 'Seleziona i servizi riguardanti questa procedura' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('servizio'),
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona i servizi inclusi', 'design_comuni_italia' ),
        )
    ) );

    //DOCUMENTI
    $cmb_informazioni->add_field( array(
        'id' => $prefix . 'documenti',
        'name'        => __( 'Documenti', 'design_comuni_italia' ),
        'desc' => __( 'Link alle schede documenti correlati.' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('documento_pubblico'),
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona i Documenti Pubblici', 'design_comuni_italia' ),
        ),
    ) );

    //Contatti
    $cmb_informazioni->add_field( array(
        'id'        => $prefix . 'unita_responsabile',
        'name'      => 'Unità Organizzativa responsabile',
        'desc'      => 'Link dell\'ufficio responsabile' ,
        'type'      => 'pw_select',
        'options'   => dci_get_posts_options('unita_organizzativa'),
        'attributes' => array(
            'placeholder'   =>  'Seleziona l\'Unità Organizzativa',
        )
    ) );

    $cmb_informazioni->add_field( array(
        'id'        => $prefix . 'punti_contatto',
        'name'      => 'Contatti dedicati',
        'desc'      => 'Telefono, mail o altri punti di contatto a cui rivolgersi per ulteriori informazioni',
        'type'      => 'pw_multiselect',
        'options'   => dci_get_posts_options('punto_contatto'),
        'attributes'    => array(
            'placeholder' =>  'Seleziona i Punti di Contatto',
        ),
    ) );

 }

/**
 * Campi della fase usati solo nella pagina della procedura
 */
add_action( 'cmb2_admin_init', 'dci_add_fase_procedura_metaboxes', 20 );
function dci_add_fase_procedura_metaboxes() {
    $prefix = '_dci_fase_';

    $cmb_procedura = new_cmb2_box( array(
        'id'           => $prefix . 'box_procedura',
        'title'        => __( 'Dettagli nelle procedure (Come fare per)', 'design_comuni_italia' ),
        'object_types' => array( 'fase' ),
        'context'      => 'normal',
        'priority'     => 'low',
    ) );

    $cmb_procedura->add_field( array(
        'id'      => $prefix . 'servizi_inclusi',
        'name'    => __( 'Servizi inclusi', 'design_comuni_italia' ),
        'desc'    => __( 'Seleziona i servizi riguardanti questa fase' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('servizio'),
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona i servizi inclusi', 'design_comuni_italia' ),
        )
    ) );

    $cmb_procedura->add_field( array(
        'id'      => $prefix . 'documenti',
        'name'    => __( 'Documenti', 'design_comuni_italia' ),
        'desc'    => __( 'Link alle schede documenti correlati.' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('documento_pubblico'),
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona i Documenti Pubblici', 'design_comuni_italia' ),
        ),
    ) );

    $cmb_procedura->add_field( array(
        'id'      => $prefix . 'unita_responsabile',
        'name'    => __( 'Unità Organizzativa responsabile', 'design_comuni_italia' ),
        'desc'    => __( 'Link dell\'ufficio responsabile', 'design_comuni_italia' ),
        'type'    => 'pw_select',
        'options' => dci_get_posts_options('unita_organizzativa'),
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona l\'Unità Organizzativa', 'design_comuni_italia' ),
        )
    ) );

    $cmb_procedura->add_field( array(
        'id'      => $prefix . 'punti_contatto',
        'name'    => __( 'Contatti dedicati', 'design_comuni_italia' ),
        'desc'    => __( 'Telefono, mail o altri punti di contatto a cui rivolgersi per ulteriori informazioni', 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('punto_contatto'),
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona i Punti di Contatto', 'design_comuni_italia' ),
        ),
    ) );

    $cmb_procedura->add_field( array(
        'id'      => $prefix . 'procedure_collegate',
        'name'    => __( 'Procedure collegate', 'design_comuni_italia' ),
        'desc'    => __( 'Le procedure in cui questa fase è stata selezionata', 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('procedura'),
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona le procedure', 'design_comuni_italia' ),
        ),
    ) );
}

/**
 * ID delle fasi presenti nel gruppo "Lista delle fasi"
 * @param mixed $gruppo
 * @return int[]
 */
function dci_get_fasi_ids_da_gruppo( $gruppo ) {
    return array_values( array_unique( array_filter( array_map( 'absint', array_column( is_array( $gruppo ) ? $gruppo : array(), 'fase_selezionata' ) ) ) ) );
}

/**
 * Relazione bidirezionale procedura / fasi. Parte prima che CMB2 salvi i campi, quindi i meta contengono ancora i vecchi valori
 */
add_action( 'save_post_procedura', 'dci_aggiorna_fasi_da_procedura' );
function dci_aggiorna_fasi_da_procedura( $procedura_id ) {
    // i campi mancano con Modifica rapida e salvataggi da codice: i collegamenti restano come sono
    if ( absint( $_POST['post_ID'] ?? 0 ) !== $procedura_id || ! isset( $_POST['_dci_procedura_descrizione_breve'] ) || ! current_user_can( 'edit_post', $procedura_id ) ) {
        return;
    }

    $nuove = dci_get_fasi_ids_da_gruppo( $_POST['_dci_procedura_fasi_raggruppate'] ?? array() );
    $vecchie = dci_get_fasi_ids_da_gruppo( get_post_meta( $procedura_id, '_dci_procedura_fasi_raggruppate', true ) );

    foreach ( array_unique( array_merge( $vecchie, $nuove ) ) as $fase_id ) {
        $collegate = array_map( 'absint', array_filter( (array) get_post_meta( $fase_id, '_dci_fase_procedure_collegate', true ) ) );
        $collegate = array_diff( $collegate, array( $procedura_id ) );
        if ( in_array( $fase_id, $nuove, true ) ) {
            $collegate[] = $procedura_id;
        }
        update_post_meta( $fase_id, '_dci_fase_procedure_collegate', array_map( 'strval', array_values( $collegate ) ) );
    }
}

add_action( 'save_post_fase', 'dci_aggiorna_procedure_da_fase' );
function dci_aggiorna_procedure_da_fase( $fase_id ) {
    // la selezione vuota non arriva in $_POST: si controlla un campo sempre presente
    if ( absint( $_POST['post_ID'] ?? 0 ) !== $fase_id || ! isset( $_POST['_dci_fase_titolo_fase'] ) || ! current_user_can( 'edit_post', $fase_id ) ) {
        return;
    }

    $nuove = array_filter( array_map( 'absint', (array) ( $_POST['_dci_fase_procedure_collegate'] ?? array() ) ) );
    $vecchie = array_filter( array_map( 'absint', (array) get_post_meta( $fase_id, '_dci_fase_procedure_collegate', true ) ) );

    foreach ( array_diff( $vecchie, $nuove ) as $procedura_id ) {
        $gruppo = get_post_meta( $procedura_id, '_dci_procedura_fasi_raggruppate', true );
        if ( is_array( $gruppo ) ) {
            $gruppo = array_filter( $gruppo, fn( $riga ) => absint( $riga['fase_selezionata'] ?? 0 ) !== $fase_id );
            update_post_meta( $procedura_id, '_dci_procedura_fasi_raggruppate', array_values( $gruppo ) );
        }
    }

    foreach ( $nuove as $procedura_id ) {
        $gruppo = get_post_meta( $procedura_id, '_dci_procedura_fasi_raggruppate', true );
        if ( ! in_array( $fase_id, dci_get_fasi_ids_da_gruppo( $gruppo ), true ) ) {
            $gruppo = is_array( $gruppo ) ? $gruppo : array();
            $gruppo[] = array( 'fase_selezionata' => (string) $fase_id, 'type_date' => 'days' );
            update_post_meta( $procedura_id, '_dci_procedura_fasi_raggruppate', $gruppo );
        }
    }
}

/**
 * Valorizzo il post content in base ai campi della procedura, necessario per la ricerca del contenuto
 * @param $data
 * @return mixed
 */
function dci_procedura_set_post_content( $data ) {

    // i campi mancano con Modifica rapida e salvataggi da codice: il contenuto resta com'è
    if ( $data['post_type'] == 'procedura' && isset( $_POST['_dci_procedura_descrizione_breve'] ) ) {
        $testi = array();
        foreach ( array( 'descrizione_breve', 'descrizione_estesa', 'a_chi_e_rivolto', 'cosa_serve_introduzione', 'come_fare_list', 'ulteriori_informazioni' ) as $campo ) {
            $testi[] = implode( '<br>', (array) ( $_POST[ '_dci_procedura_' . $campo ] ?? '' ) );
        }
        $data['post_content'] = implode( '<br>', $testi );
    }

    return $data;
}
add_filter( 'wp_insert_post_data' , 'dci_procedura_set_post_content' , '99', 1 );

/**
 * Colonne "Fasi" nell'elenco delle procedure e "Come fare per" nell'elenco delle fasi
 */
add_filter( 'manage_procedura_posts_columns', function ( $columns ) {
    return array_slice( $columns, 0, 2, true ) + array( 'dci_fasi' => __( 'Fasi', 'design_comuni_italia' ) ) + $columns;
} );
add_filter( 'manage_fase_posts_columns', function ( $columns ) {
    return array_slice( $columns, 0, 2, true ) + array( 'dci_procedure' => __( 'Come fare per', 'design_comuni_italia' ) ) + $columns;
} );
add_action( 'manage_procedura_posts_custom_column', 'dci_procedura_column_content', 10, 2 );
add_action( 'manage_fase_posts_custom_column', 'dci_procedura_column_content', 10, 2 );
function dci_procedura_column_content( $column, $post_id ) {
    if ( $column === 'dci_fasi' ) {
        $ids = dci_get_fasi_ids_da_gruppo( get_post_meta( $post_id, '_dci_procedura_fasi_raggruppate', true ) );
    } elseif ( $column === 'dci_procedure' ) {
        $ids = array_filter( (array) get_post_meta( $post_id, '_dci_fase_procedure_collegate', true ) );
    } else {
        return;
    }

    $links = array();
    foreach ( array_filter( array_map( 'get_post', $ids ) ) as $collegato ) {
        $url = get_edit_post_link( $collegato );
        $links[] = $url ? sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $collegato->post_title ) ) : esc_html( $collegato->post_title );
    }
    echo $links ? implode( ', ', $links ) : '—';
}
