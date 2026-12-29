<?php

/**
 * Definisce post type Persona pubblica
 */
add_action( 'init', 'dci_register_post_type_persona_pubblica', 60 );
function dci_register_post_type_persona_pubblica() {

    $labels = array(
        'name'          => _x( 'Persone Pubbliche', 'Post Type General Name', 'design_comuni_italia' ),
        'singular_name' => _x( 'Persona Pubblica', 'Post Type Singular Name', 'design_comuni_italia' ),
        'add_new'       => _x( 'Aggiungi una Persona Pubblica', 'Post Type Singular Name', 'design_comuni_italia' ),
        'add_new_item'  => _x( 'Aggiungi una nuova Persona Pubblica', 'Post Type Singular Name', 'design_comuni_italia' ),
        'edit_item'       => _x( 'Modifica la Persona Pubblica', 'Post Type Singular Name', 'design_comuni_italia' ),
        'featured_image' => __( 'Immagine di riferimento della Persona Pubblica', 'design_comuni_italia' ),
    );

    $args   = array(
        'label'         => __( 'Persona pubblica', 'design_comuni_italia' ),
        'labels'        => $labels,
        'supports'      => array( 'editor'),
        'hierarchical'  => false,
        'public'        => true,
        'menu_position' => 5,
        'menu_icon'     => 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="2 2 20 20"><path fill="#a7aaad" fill-rule="evenodd" d="M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zm0 1.5a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h14a.5.5 0 0 0 .5-.5V7a.5.5 0 0 0-.5-.5zM9 8a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM6 16a3 3 0 0 1 6 0zM14 9.5h4V11h-4zM14 13h4v1.5h-4z"/></svg>'), // tessera: WordPress ha una sola icona di persone, quella di Utenti
        'has_archive'   => true,
        'rewrite' => array('slug' => 'persona_pubblica','with_front' => false),
        'capability_type' => array('persona_pubblica', 'persone_pubbliche'),
        'map_meta_cap'    => true,
        'description'    => __( 'Questa Tipologia descrive le Persone Pubbliche dell\'Amministrazione', 'design_comuni_italia' ),
    );
    register_post_type('persona_pubblica', $args );

    remove_post_type_support( 'persona_pubblica', 'editor');
}

/**
 * Aggiungo label sotto il titolo
 */
//add_action( 'edit_form_after_title', 'dci_persona_pubblica_add_content_after_title' );
function dci_persona_pubblica_add_content_after_title($post) {
    if($post->post_type == "persona_pubblica")
        _e('<span><i>il <b>Titolo</b> è il <b>Nome della Persona Pubblica</b>.</i></span><br><br>', 'design_comuni_italia' );
}

/**
 * Crea i metabox del post type Persona pubblica
 */
add_action( 'cmb2_init', 'dci_add_persona_pubblica_metaboxes' );
function dci_add_persona_pubblica_metaboxes() {

    $prefix = '_dci_persona_pubblica_';

    $cmb_user = new_cmb2_box( array(
        'id'               => $prefix . 'persona_box',
        'title'            => __( 'Persona', 'design_comuni_italia' ),
        'object_types'     => array( 'persona_pubblica' ),
        'context'      => 'normal',
        'priority'     => 'high',
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'nome',
        'name'        => __( 'Nome *', 'design_comuni_italia' ),
        'type' => 'text',
        'attributes' => array(
            'required' => 'required'
        )
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'cognome',
        'name'        => __( 'Cognome *', 'design_comuni_italia' ),
        'type' => 'text',
        'attributes' => array(
            'required' => 'required'
        )
    ) );

    $cmb_user->add_field( array(
        'id'         => $prefix . 'descrizione_breve',
        'name'       => __( 'Descrizione breve', 'design_comuni_italia' ),
        'desc' => __( 'Breve descrizione della Persona Pubblica. Comparirà all\'interno delle card di presentazione del contenuto.' , 'design_comuni_italia' ),
        'type'       => 'textarea',
        'attributes'    => array(
            'maxlength'  => '255',
        ),
    ) );

    $cmb_user->add_field( array(
        'name'    => __( 'Foto della Persona', 'design_comuni_italia' ),
        'desc'    => __( 'Inserire una fotografia che ritrae il soggetto descritto nella scheda', 'design_comuni_italia' ),
        'id'      => $prefix . 'foto',
        'type'    => 'file',
    ) );
    

    $cmb_user->add_field( array(
        'id' => $prefix . 'incarichi_1',
        'name'    => __( 'Incarichi *' ),
        'desc' => __( 'Gli incarichi che la persona ricopre. Puoi modificare queste informazioni dalle impostazioni degli incarichi.' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_incarichi_con_unita_organizzativa(),
        'default_cb' => 'set_to_current_persona_pubblica_incarichi',
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona le Unità Organizzative', 'design_comuni_italia' ),
            'disabled' => 'true',
            'required' => 'required'
        ),
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'organizzazioni',
        'name'    => __( 'Unità organizzative' ),
        'desc' => __( 'Le organizzazioni di cui fa parte senza un incarico specifico.' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('unita_organizzativa'),
        'attributes' => array(
            'placeholder' =>  __( 'Seleziona le Unità Organizzative', 'design_comuni_italia' ),
        )
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'competenze',
        'name'        => __( 'Competenze', 'design_comuni_italia' ),
        'desc' => __( 'Se Persona Politica, descrizione testuale del ruolo, comprensiva delle deleghe <br> OPPURE se Persona Amministrativa, descrizione dei compiti di cui si occupa la persona <br> OPPURE se Persona Assistenziale-Sanitaria, descrizione dei compiti di cui si occupa la persona.' , 'design_comuni_italia' ),
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => 10,
            'teeny' => false,
        ),
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'biografia',
        'name'        => __( 'Biografia', 'design_comuni_italia' ),
        'desc' => __( 'Solo per Persona Politica: testo descrittivo che riporta la biografia della persona.' , 'design_comuni_italia' ),
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => 10,
            'teeny' => false,
        ),
    ) );

    $cmb_user->add_field( array(
        'name'       => __('Galleria di immagini', 'design_comuni_italia' ),
        'desc' => __( 'Solo per Persona Politica: gallery dell attività politica e istituzionale della persona.' , 'design_comuni_italia' ),
        'id'             => $prefix . 'gallery',
        'type' => 'file_list',
        'query_args' => array( 'type' => 'image' ),
        'attributes'    => array(
            'data-conditional-id'     => $prefix.'tipologia_persona',
            'data-conditional-value'  => "Persona Politica",
        ),
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'orari_ricevimento',
        'name'        => __( 'Orari di ricevimento', 'design_comuni_italia' ),
        'desc' => __( 'Gli orari in cui questa persona è disponibile per ricevere il pubblico' , 'design_comuni_italia' ),
        'type'    => 'wysiwyg',
        'options' => array(
            'textarea_rows' => 10,
            'teeny' => false,
        ),
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'punti_contatto',
        'name'        => __( 'Punti di contatto *', 'design_comuni_italia' ),
        'desc' => __( 'Telefono, mail o altri punti di contatto<br><a href="post-new.php?post_type=punto_contatto">Inserisci Punto di Contatto</a>' , 'design_comuni_italia' ),
        'type'    => 'pw_multiselect',
        'options' => dci_get_posts_options('punto_contatto'),
        'attributes'    => array(
            'required'    => 'required',
            'placeholder' =>  __( ' Seleziona i Punti di Contatto', 'design_comuni_italia' ),
        ),
    ) );

    $cmb_user->add_field( array(
        'name'       => __('Curriculum Vitae', 'design_comuni_italia' ),
        'id'             => $prefix . 'curriculum_vitae',
        'type' => 'file',
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'situazione_patrimoniale',
        'name'        => __( 'Situazione patrimoniale', 'design_comuni_italia' ),
        'desc' => __( 'Solo per Persona Politica: situazione patrimoniale della persona' , 'design_comuni_italia' ),
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => 10,
            'teeny' => false,
        ),
    ) );

    $cmb_user->add_field( array(
        'id'             => $prefix . 'dichiarazione_redditi',
        'name' => __( 'Dichiarazione dei redditi' , 'design_comuni_italia' ),
        'desc'       => __('Obbligatorio per Persona che ha incarichi o cariche politiche: copia dell\'ultima dichiarazione dei redditi soggetti all\'imposta sui redditi delle persone fisiche Per il soggetto, il coniuge non separato e i parenti entro il secondo grado, ove gli stessi vi consentano (NB: dando eventualmente evidenza del mancato consenso) (NB: è necessario limitare, con appositi accorgimenti a cura dell\'interessato o della amministrazione, la pubblicazione dei dati sensibili)', 'design_comuni_italia' ),
        'type' => 'file_list',
    ) );

    $cmb_user->add_field( array(
        'id'             => $prefix . 'spese_elettorali',
        'name' => __( 'Spese elettorali' , 'design_comuni_italia' ),
        'desc'       => __('Obbligatorio per Persona che ha incarichi o cariche politiche:: dichiarazione concernente le spese sostenute e le obbligazioni assunte per la propaganda elettorale ovvero attestazione di essersi avvalsi esclusivamente di materiali e di mezzi propagandistici predisposti e messi a disposizione dal partito o dalla formazione politica della cui lista il soggetto ha fatto parte, con l\'apposizione della formula «sul mio onore affermo che la dichiarazione corrisponde al vero» (con allegate copie delle dichiarazioni relative a finanziamenti e contributi per un importo che nell\'anno superi 5.000 €)', 'design_comuni_italia' ),
        'type' => 'file_list',
    ) );

    $cmb_user->add_field( array(
        'id'             => $prefix . 'variazione_situazione_patrimoniale',
        'name' => __( 'Variazione situazione patrimoniale' , 'design_comuni_italia' ),
        'desc'       => __('Obbligatorio per Persona che ha incarichi o cariche politiche:: attestazione concernente le variazioni della situazione patrimoniale intervenute nell\'anno precedente e copia della dichiarazione dei redditi Per il soggetto, il coniuge non separato e i parenti entro il secondo grado, ove gli stessi vi consentano (NB: dando eventualmente evidenza del mancato consenso)', 'design_comuni_italia' ),
        'type' => 'file_list',
    ) );

    $cmb_user->add_field( array(
        'id'             => $prefix . 'altre_cariche',
        'name' => __( 'Altre cariche' , 'design_comuni_italia' ),
        'desc'       => __('Obbligatorio per Persona che ha incarichi o cariche politiche: i dati relativi all\'assunzione di altre cariche, presso enti pubblici o privati, ed i relativi compensi a qualsiasi titolo corrisposti.', 'design_comuni_italia' ),
        'type' => 'file_list',
    ) );

    $cmb_user->add_field( array(
        'id' => $prefix . 'ulteriori_informazioni',
        'name'        => __( 'Ulteriori informazioni', 'design_comuni_italia' ),
        'desc' => __( 'Ulteriori informazioni relative alla persona.' , 'design_comuni_italia' ),
        'type' => 'wysiwyg',
        'options' => array(
            'textarea_rows' => 10,
            'teeny' => false,
        ),
    ) );

}

/**
 * Valorizzo il post title in base ai campi Nome e Cognome
 * @param $data
 * @return mixed
 */
function dci_persona_pubblica_set_post_title( $data ) {

    if($data['post_type'] == 'persona_pubblica') {

        if(isset($_POST['_dci_persona_pubblica_nome'])  && isset($_POST['_dci_persona_pubblica_cognome']) ) {

            $nome = $_POST['_dci_persona_pubblica_nome'];
            $cognome = $_POST['_dci_persona_pubblica_cognome'];
            $title = $nome.' '.$cognome;
            $data['post_title'] =  $title ;
            unset($data['post_name']);
        }

        $descrizione_breve = '';
        if (isset($_POST['_dci_persona_pubblica_descrizione_breve'])) {
            $descrizione_breve = $_POST['_dci_persona_pubblica_descrizione_breve'];
        }

        $competenze= '';
        if (isset($_POST['_dci_persona_pubblica_competenze'])) {
            $competenze = $_POST['_dci_persona_pubblica_competenze'];
        }

        $info = '';
        if (isset($_POST['_dci_persona_pubblica_ulteriori_informazioni'])) {
            $info = $_POST['_dci_persona_pubblica_ulteriori_informazioni'];
        }

        $content = $descrizione_breve.'<br>'.$competenze.'<br>'.$info;

        // i campi mancano con Modifica rapida e salvataggi da codice: il contenuto resta com'è
        if (isset($_POST['_dci_persona_pubblica_descrizione_breve'])) {
            $data['post_content'] = $content;
        }
    }

    return $data;
}
add_filter( 'wp_insert_post_data' , 'dci_persona_pubblica_set_post_title' , '99', 1 );

new dci_bidirectional_cmb2("_dci_persona_pubblica_", "persona_pubblica", "organizzazioni", "persona_box", "_dci_unita_organizzativa_persone_struttura");

new dci_bidirectional_cmb2("_dci_persona_pubblica_", "persona_pubblica", "incarichi", "persona_box", "_dci_incarico_persona");



function set_to_current_persona_pubblica_incarichi($field_args, $field  ) {
	return dci_get_meta("incarichi", "_dci_persona_pubblica_", $field->object_id) ?? [];
}