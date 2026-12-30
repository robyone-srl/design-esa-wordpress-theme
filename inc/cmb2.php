<?php
/**
 * cmb2 field plugins
 */
require 'lib/CMB2/init.php';
require 'lib/CMB2-conditional-logic/cmb2-conditional-logic.php';
require 'lib/CMB2-field-Leaflet-Geocoder/cmb-field-leaflet-map.php';
require 'lib/cmb2-attached-posts/cmb2-attached-posts-field.php';
require 'lib/CMB2-taxonomy-hierarchy-child.php';

function asset_path_faiconselect() { // Fix for $asset_path issue for Icon field
    return get_template_directory_uri(). '/inc/lib/cmb2-field-type-font-awesome'; //Change to correct path.
}
add_filter( 'sa_cmb2_field_faiconselect_asset_path', 'asset_path_faiconselect' );
require 'lib/cmb2-field-type-font-awesome/iconselect.php';

add_filter( 'pw_cmb2_field_select2_asset_path', function ($var){return get_template_directory_uri().'/inc/lib/cmb-field-select2-master';});
require 'lib/cmb-field-select2-master/cmb-field-select2.php';

/**
 * CMB2 applica wp_kses_post() al valore ancora "slashato" di $_POST: con href="..." le virgolette
 * escapate (\") rompono il parsing, il protocollo viene rimosso e si aggiunge &quot; in coda all'URL.
 * Come wp_filter_post_kses() del core: si toglie lo slash, si filtra e si rimette lo slash
 * (update_metadata() lo rimuove al salvataggio).
 */
function dci_cmb2_sanitize_html_unslashed( $override_value, $value ) {
	if ( null === $value ) {
		return '';
	}
	$kses = function ( $v ) {
		return wp_slash( wp_kses_post( wp_unslash( $v ) ) );
	};
	return is_array( $value ) ? array_map( $kses, $value ) : $kses( $value );
}
add_filter( 'cmb2_sanitize_wysiwyg', 'dci_cmb2_sanitize_html_unslashed', 10, 2 );
add_filter( 'cmb2_sanitize_textarea_small', 'dci_cmb2_sanitize_html_unslashed', 10, 2 );

//Opzioni per i campi select dei metabox cmb2

/**
 * tutti gli Utenti/Persone
 * @param false $query_args
 * @return array
 */
function dci_get_user_options( $query_args = false) {

	if(!$query_args)
		$query_args['fields'] = array( 'ID', 'user_login' );

	$users = get_users( $query_args );

	$user_options = array();
	if ( $users ) {
		foreach ( $users as $user ) {
			$user_options[ $user->ID ] = $user->user_login;
		}
	}

	return $user_options;
}

/**
 * tutti i post di un dato tipo
 * @param string $post_type
 * @param false $parent
 * @param false $addnone
 * @return array
 */
function dci_get_posts_options( $post_type = 'post', $parent = false, $addnone=false) {

    if($parent)
        $posts = get_posts('post_type='.$post_type.'&posts_per_page=-1&orderby=title&order=ASC&post_parent=0');
    else
        $posts = get_posts('post_type='.$post_type.'&posts_per_page=-1&orderby=title&order=ASC');

    $options = array();
    if($addnone)
        $options[0]=__('Nessun contenuto','design_comuni_italia');
    if ( $posts ) {
        foreach ( $posts as $post) {
            $options[ $post->ID ] = $post->post_title;
        }
    }

    return $options;
}

/**
 * Testo di un contenuto nei campi con ricerca AJAX.
 * L'ID rende unico il testo: pw_multiselect lo usa per riordinare le voci.
 * @param WP_Post $post
 * @return string testo semplice, da proteggere quando si stampa in HTML
 */
function dci_get_post_option_label( $post ) {
    return sprintf( '%s - %s (%d)', html_entity_decode( $post->post_title, ENT_QUOTES ), get_post_type_labels( get_post_type_object( $post->post_type ) )->singular_name, $post->ID );
}

/**
 * @param WP_Term $term
 * @return string testo semplice, da proteggere quando si stampa in HTML
 */
function dci_get_term_option_label( $term ) {
    return sprintf( '%s - %s', html_entity_decode( $term->name, ENT_QUOTES ), get_taxonomy( $term->taxonomy )->labels->name );
}

/**
 * Opzioni di un campo con ricerca AJAX: solo i contenuti e i termini ("id|tassonomia") già salvati, gli altri arrivano dalla ricerca
 * @param CMB2_Field $field
 * @return array
 */
function dci_get_saved_post_options( $field ) {
    $options = array();

    foreach ( array_filter( (array) $field->value() ) as $id ) {
        if ( strpos( $id, '|' ) !== false ) {
            $term = get_term( (int) $id );
            if ( $term instanceof WP_Term ) {
                $options[ $id ] = esc_html( dci_get_term_option_label( $term ) );
            }
            continue;
        }

        $post = get_post( $id );
        if ( $post && post_type_exists( $post->post_type ) ) {
            $options[ $post->ID ] = esc_html( dci_get_post_option_label( $post ) ); // CMB2 non protegge le etichette
        }
    }

    return $options;
}

/**
 * Attributi che attivano la ricerca AJAX di Select2 in un campo pw_select o pw_multiselect
 * @param string[] $post_types
 * @param string[] $tassonomie se indicate, la ricerca include anche i loro termini
 * @return array
 */
function dci_get_ajax_search_attributes( $post_types, $tassonomie = array() ) {
    return array(
        'data-ajax--url' => add_query_arg( array(
            'action' => 'dci_cerca_contenuti',
            'tipi' => implode( ',', $post_types ),
            'tassonomie' => implode( ',', $tassonomie ),
            '_ajax_nonce' => wp_create_nonce( 'dci_cerca_contenuti' ),
        ), admin_url( 'admin-ajax.php' ) ),
        'data-ajax--delay' => 250,
    );
}

/**
 * Ricerca AJAX dei contenuti per titolo, nel formato atteso da Select2.
 * Senza testo restituisce i contenuti più recenti.
 */
add_action( 'wp_ajax_dci_cerca_contenuti', 'dci_cerca_contenuti' );
function dci_cerca_contenuti() {
    check_ajax_referer( 'dci_cerca_contenuti' );

    // edit_argomenti: la ricerca è usata anche nella modifica degli argomenti
    if ( ! current_user_can( 'manage_theme_options' ) && ! current_user_can( 'edit_argomenti' ) ) {
        wp_send_json_error( null, 403 );
    }

    $post_types = array_intersect(
        explode( ',', sanitize_text_field( wp_unslash( $_GET['tipi'] ?? '' ) ) ),
        array_filter( array( 'evento', 'luogo', 'unita_organizzativa', 'documento_pubblico', 'servizio', 'notizia', 'dataset', 'page', 'sito_tematico', 'domanda_frequente', 'procedura' ), 'post_type_exists' )
    );

    if ( ! $post_types ) {
        wp_send_json_error( null, 400 );
    }

    $testo = sanitize_text_field( wp_unslash( $_GET['q'] ?? '' ) );

    $tassonomie = array_intersect(
        explode( ',', sanitize_text_field( wp_unslash( $_GET['tassonomie'] ?? '' ) ) ),
        array( 'categorie_servizio', 'tipi_evento', 'tipi_notizia', 'tipi_luogo', 'tipi_unita_organizzativa', 'tipi_incarico', 'argomenti', 'tipi_documento' )
    );

    $termini = $tassonomie && $testo !== '' ? get_terms( array(
        'taxonomy'   => $tassonomie,
        'name__like' => $testo,
        'number'     => 20,
        'hide_empty' => false,
    ) ) : array();

    $posts = get_posts( array(
        'post_type'      => $post_types,
        'posts_per_page' => 20,
        's'              => $testo,
        'search_columns' => array( 'post_title' ),
    ) );

    wp_send_json( array(
        'results' => array_merge(
            array_map( function ( $term ) {
                return array( 'id' => $term->term_id . '|' . $term->taxonomy, 'text' => dci_get_term_option_label( $term ) );
            }, $termini ),
            array_map( function ( $post ) {
                return array( 'id' => $post->ID, 'text' => dci_get_post_option_label( $post ) );
            }, $posts )
        ),
    ) );
}

/**
 * tutte le pagine
 * @param false $parent
 * @param false $addnone
 * @return array
 */
function dci_get_first_level_pages_options($addnone=false) {
    $pages = get_pages();
    $options = array();
    if($addnone)
        $options[0]=__('Nessuna pagina','design_comuni_italia');
    if ( $pages ) {
        foreach ( $pages as $page) {
            if($page-> post_parent == 0){
                $options[ $page->ID ] = $page->post_title;
            }
        }
    }
    return $options;
}

/**
 * tutte le pagine di secondo livello
 * @param $parent Pagina genitore
 */
function dci_get_children_pages_options($parent = '',$addnone=false) {
    if($parent !== ''){
        $page = dci_get_page_by_title( $parent );
        $pages = get_pages(array('child_of'=>$page->ID));
    }
    else
        $pages = get_pages(array('child_of'=>0));//all pages
    if($addnone)
        $options[0]=__('Nessuna pagina','design_comuni_italia');
    if ( $pages ) {
        foreach ( $pages as $page) {
            $options[ $page->ID ] = $page->post_title;
        }
    }
    return $options;
}

/**
 * tutti i termini di una data tassonomia
 * @param $taxonomy_name
 * @param false $query_args
 * @return array
 */
function dci_get_terms_options( $taxonomy_name, $with_slug = false, $hide_empty = false) {

    $terms = get_terms( array(
        'taxonomy' => $taxonomy_name,
        'hide_empty' => $hide_empty,
    ));

    $options = array();

    if ($terms && $with_slug) {
        foreach ( $terms as $term ) {
            if ($term->slug != 'account')
                $options[ $term->slug ] = $term->name;
        }
    }

    if ( $terms && !$with_slug) {
        foreach ( $terms as $term ) {
            $options[ $term->term_id ] = $term->name;
        }
    }
    return $options;
}


/**
 * Vecchia home: da eliminare, vedi dci_converti_home_sezioni().
 * tutti i termini delle tassonomie indicate
 * @param $taxonomies_name
 * @param false $query_args
 * @return array
 */
function dci_get_multi_taxonomies_terms_options($taxonomies_name, $with_slug = false, $hide_empty = false) {
    $options = array();
	
    foreach ( $taxonomies_name as $tax ) {
		$tax_label = $tax;
		
		$taxonomy_obj = get_taxonomy( $tax );
		if ( $taxonomy_obj )
    		$tax_label = $taxonomy_obj->labels->name;
			
        $terms = get_terms( array(
            'taxonomy'   => $tax,
            'hide_empty' => $hide_empty,
        ) );

        if ( ! is_wp_error( $terms ) ) {
            foreach ( $terms as $term ) {
				if($with_slug) {
                	$options[ $term->slug . '|' . $tax ] = $term->name . " ({$tax_label})";
				} else {
					$options[ $term->term_id . '|' . $tax ] = $term->name . " ({$tax_label})";
				}
            }
        }
    }

    return $options;
}

/**
 * @param string $type
 * @return string[]
 */
function dci_get_bootstrap_icon_options($category = 'all'){
    $all =  array (
        'it-arrow-down'=> 'it-arrow-down',
        'it-arrow-down-circle'=> 'it-arrow-down-circle',
        'it-arrow-down-triangle'=> 'it-arrow-down-triangle',
        'it-arrow-left'=> 'it-arrow-left',
        'it-arrow-left-circle'=> 'it-arrow-left-circle',
        'it-arrow-left-triangle'=> 'it-arrow-left-triangle',
        'it-arrow-right'=> 'it-arrow-right',
        'it-arrow-right-circle'=> 'it-arrow-right-circle',
        'it-arrow-right-triangle'=> 'it-arrow-right-triangle',
        'it-arrow-up'=> 'it-arrow-up',
        'it-arrow-up-circle'=> 'it-arrow-up-circle',
        'it-arrow-up-triangle'=> 'it-arrow-up-triangle',
        'it-ban'=> 'it-ban',
        'it-bookmark'=> 'it-bookmark',
        'it-box'=> 'it-box',
        'it-burger'=> 'it-burger',
        'it-calendar'=> 'it-calendar',
        'it-camera'=> 'it-camera',
        'it-card'=> 'it-card',
        'it-chart-line'=> 'it-chart-line',
        'it-check'=> 'it-check',
        'it-check-circle'=> 'it-check-circle',
        'it-chevron-left'=> 'it-chevron-left',
        'it-chevron-right'=> 'it-chevron-right',
        'it-clip'=> 'it-clip',
        'it-clock'=> 'it-clock',
        'it-close'=> 'it-close',
        'it-close-big'=> 'it-close-big',
        'it-close-circle'=> 'it-close-circle',
        'it-code-circle'=> 'it-code-circle',
        'it-collapse'=> 'it-collapse',
        'it-comment'=> 'it-comment',
        'it-copy'=> 'it-copy',
        'it-delete'=> 'it-delete',
        'it-download'=> 'it-download',
        'it-error'=> 'it-error',
        'it-exchange-circle'=> 'it-exchange-circle',
        'it-expand'=> 'it-expand',
        'it-external-link'=> 'it-external-link',
        'it-file'=> 'it-file',
        'it-files'=> 'it-files',
        'it-flag'=> 'it-flag',
        'it-folder'=> 'it-folder',
        'it-fullscreen'=> 'it-fullscreen',
        'it-funnel'=> 'it-funnel',
        'it-hearing'=> 'it-hearing',
        'it-help'=> 'it-help',
        'it-help-circle'=> 'it-help-circle',
        'it-horn'=> 'it-horn',
        'it-inbox'=> 'it-inbox',
        'it-info-circle'=> 'it-info-circle',
        'it-key'=> 'it-key',
        'it-link'=> 'it-link',
        'it-list'=> 'it-list',
        'it-locked'=> 'it-locked',
        'it-mail'=> 'it-mail',
        'it-map-marker'=> 'it-map-marker',
        'it-map-marker-circle'=> 'it-map-marker-circle',
        'it-map-marker-minus'=> 'it-map-marker-minus',
        'it-map-marker-plus'=> 'it-map-marker-plus',
        'it-maximize'=> 'it-maximize',
        'it-maximize-alt'=> 'it-maximize-alt',
        'it-minimize'=> 'it-minimize',
        'it-minus'=> 'it-minus',
        'it-minus-circle'=> 'it-minus-circle',
        'it-more-actions'=> 'it-more-actions',
        'it-more-items'=> 'it-more-items',
        'it-note'=> 'it-note',
        'it-open-source'=> 'it-open-source',
        'it-pa'=> 'it-pa',
        'it-password-invisible'=> 'it-password-invisible',
        'it-password-visible'=> 'it-password-visible',
        'it-pencil'=> 'it-pencil',
        'it-piattaforme'=> 'it-piattaforme',
        'it-pin'=> 'it-pin',
        'it-plug'=> 'it-plug',
        'it-plus'=> 'it-plus',
        'it-plus-circle'=> 'it-plus-circle',
        'it-presentation'=> 'it-presentation',
        'it-print'=> 'it-print',
        'it-refresh'=> 'it-refresh',
        'it-restore'=> ' it-restore',
        'it-rss'=> 'it-rss',
        'it-rss-square'=> 'it-rss-square',
        'it-search'=> 'it-search',
        'it-settings'=> 'it-settings',
        'it-share'=> 'it-share',
        'it-software'=> 'it-software',
        'it-star-full'=> 'it-star-full',
        'it-star-outline'=> 'it-star-outline',
        'it-telephone'=> 'it-telephone',
        'it-tool'=> 'it-tool',
        'it-unlocked'=> 'it-unlocked',
        'it-upload'=> 'it-upload',
        'it-user'=> 'it-user',
        'it-video'=> 'it-video',
        'it-warning'=> 'it-warning',
        'it-warning-circle'=> 'it-warning-circle',
        'it-wifi'=> 'it-wifi',
        'it-zoom-in'=> 'it-zoom-in',
        'it-zoom-out'=> 'it-zoom-out',
        'it-behance' => 'it-behance',
        'it-facebook' => 'it-facebook',
        'it-facebook-square' => 'it-facebook-square',
        'it-flickr' => 'it-flickr',
        'it-flickr-square' => 'it-flickr-square',
        'it-github' => 'it-github',
        'it-instagram' => 'it-instagram',
        'it-linkedin' => 'it-linkedin',
        'it-linkedin-square' => 'it-linkedin-square',
        'it-medium' => 'it-medium',
        'it-medium-square' =>  'it-medium-square',
        'it-telegram' => 'it-telegram',
        'it-twitter' => 'it-twitter',
        'it-twitter-square' => 'it-twitter-square',
        'it-whatsapp' => 'it-whatsapp',
        'it-whatsapp-square' => 'it-whatsapp-square',
        'it-youtube' => 'it-youtube',
        'it-google' => 'it-google',
        'it-designers-italia'=>'it-designers-italia',
        'it-team-digitale'=>'it-team-digitale'
    );
    $social = array(
        'it-facebook' => 'it-facebook',
        'it-facebook-square' => 'it-facebook-square',
        'it-flickr' => 'it-flickr',
        'it-flickr-square' => 'it-flickr-square',
        'it-github' => 'it-github',
        'it-instagram' => 'it-instagram',
        'it-linkedin' => 'it-linkedin',
        'it-linkedin-square' => 'it-linkedin-square',
        'it-medium' => 'it-medium',
        'it-medium-square' =>  'it-medium-square',
        'it-telegram' => 'it-telegram',
        'it-twitter' => 'it-twitter',
        'it-twitter-square' => 'it-twitter-square',
        'it-whatsapp' => 'it-whatsapp',
        'it-whatsapp-square' => 'it-whatsapp-square',
        'it-youtube' => 'it-youtube',
        'it-google' => 'it-google',
        'it-behance' => 'it-behance',
    );
    $extra =array(
        'it-designers-italia'=>'it-designers-italia',
        'it-team-digitale'=>'it-team-digitale'
    );

    if($category == 'social'){
        return $social;
    }

    if ($category == 'extra'){
        return $extra;
    }

    if ($category == 'it-social'){
        return array_merge($extra,$social);
    }


    return $all;
}

/**
 * Tutte le label (al singolare) delle Tipologie del Sito dei Comuni Italiani (label in maiuscolo)
 * @return array
 */
function dci_get_tipologie_singular_labels(){
    $tipologie = dci_get_tipologie_names();
    $singular_labels = array();
    foreach($tipologie as $tipologia){
        $label = get_post_type_object( $tipologia )->labels->singular_name;
        $singular_labels [$tipologia] = $label;
    }
    return $singular_labels;
}



/**
 * bidirectional relation
 */

 class dci_bidirectional_cmb2 {
	private $prefix;
	private $post_type_from;
	private $post_field_from;
	private $box_from;
	private $post_field_to;

	public function __construct ($prefix, $post_type_from, $post_field_from, $box_from, $post_field_to) {

		$this->prefix = $prefix;
		$this->post_type_from = $post_type_from;
		$this->post_field_from = $prefix.$post_field_from;
		$this->box_from = $prefix.$box_from;
		$this->post_field_to = $post_field_to;

		add_action( 'pre_post_update', array(&$this, 'get_old_values') );
		add_action( 'before_delete_post', array(&$this,'posts_delete') );
		add_action( 'save_post_'.$post_type_from, array(&$this,'posts_save'), 10, 3 );
		add_action( 'cmb2_save_field_'.$this->post_field_from, array(&$this,'posts_bidirectional'), 10, 3 );
	}

	public function get_old_values( $post_ID ) {
		// check if post type is not a 'revision'. Otherwise the hook fires more than once.
		if ( $this->post_type_from === get_post_type( $post_ID ) ) {
			$old_values = get_post_meta( $post_ID, $this->post_field_from, true );
			// Retrieve a CMB2 instance
			$cmb = cmb2_get_metabox( $this->box_from );
			//$old_values = $cmb->get_field( '_cmb2_attached_posts_ids' )->escaped_value();
			$cmb->update_field_property($this->post_field_from, 'old_values', $old_values );
		}
	}

	public function posts_delete( $post_ID ) {
        if ( $this->post_type_from !== get_post_type( $post_ID ) )
            return;

		if ( ! $unbind_posts = get_post_meta( $post_ID, $this->post_field_from, true ) ) {
			return;
		}
		foreach ( (array)$unbind_posts as $value => $id ) {
			$post_values = get_post_meta( $id, $this->post_field_to, true );
			if(is_array($post_values)){
                $pos = array_search( $post_ID, $post_values );
                if($pos !== false){
                    unset( $post_values[ $pos ] );
                    update_post_meta( $id, $this->post_field_to, $post_values );
                }
            }

		}
	}

    public function posts_save($post_id, $post, $update){

        //check if all related entities still exist and remove those that don't

        $old_values = get_post_meta($post_id, $this->post_field_from, true);

        if(!$old_values || !is_array($old_values))
            return;
        
        $new_values = array_filter($old_values, fn ($other_post_id) => get_post($other_post_id));
        update_post_meta( $post_id, $this->post_field_from, $new_values );
    }


    public function posts_bidirectional( $updated, $action, $field ) {
        if ( ! $updated ) {
            return;
        }
        // getting old values
        if(isset($field->args['old_values']))
            $old_values = $field->args['old_values'];
        // getting current post id
        $object_id = $field->object_id;
        // getting meta key
        $meta_key = $this->post_field_from;
        $meta_key_dest = $this->post_field_to;

        // getting new values from the Attached Posts field
        //$related_posts = $field->escaped_value();
        $related_posts = get_post_meta( $object_id, $meta_key, true );
        // update meta field for each selected post with current Post ID
        foreach ( (array) $related_posts as $post => $id ) {
            $field_ids = get_post_meta( $id, $meta_key_dest, true );
            if($field_ids == '')
                $field_ids = array();
            if ( is_array($field_ids) && in_array( $object_id ,$field_ids ) ) {
                continue;
            } else {
                if(is_array($field_ids)){
                    $field_ids[] = $object_id;
                }
                else{
                    $field_ids = $object_id;
                }
            }
            update_post_meta( $id, $meta_key_dest, $field_ids );

        }
        // deleting removed relationships
        $unbind_posts = array();

        if ( ! empty( $related_posts ) && ! empty( $old_values ) ) {
            $unbind_posts = is_array($old_values) ? array_diff( $old_values, $related_posts ) : [$old_values];
        } elseif ( ! empty( $old_values ) ) {
            $unbind_posts = $old_values;
        }

        foreach ( (array) $unbind_posts as $value => $post_id ) {
            // check if there is no meta field by some reason
            if ( ! $post_values = get_post_meta( $post_id, $meta_key_dest, true ) ) {
                continue;
            }

            if(is_array($post_values)){
                $pos = array_search( $object_id, $post_values );

                if($pos !== false){
                    unset( $post_values[ $pos ] );
                    update_post_meta( $post_id, $meta_key_dest, $post_values );
                }
            }
            else{
                delete_post_meta( $post_id, $meta_key_dest );
            }
		}
	}
}