<?php

/**
 * Design Comuni Italia functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Design_Comuni_Italia
 */

/*
* Fix errori accessibilità e standard HTML e CSS
*/
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

/**
 * Funzionalità Trasversali
 */
require get_template_directory() . '/inc/funzionalita_trasversali.php';

/**
 * Captcha dei moduli
 */
require get_template_directory() . '/inc/captcha.php';

/**
 * Orari prenotabili
 */
require get_template_directory() . '/inc/appuntamenti.php';

/**
 * Notifiche email e report valutazioni
 */
require get_template_directory() . '/inc/notifiche.php';

/**
 * Load more posts
 */
require get_template_directory() . '/inc/load_more.php';

/**
 * Vocabolario
 */
require get_template_directory() . '/inc/vocabolario.php';

/**
 * Extend User Taxonomy
 */
require get_template_directory() . '/inc/extend-tax-to-user.php';

/**
 * Implement Plugin Activations Rules
 */
require get_template_directory() . '/inc/theme-dependencies.php';

/**
 * Implement CMB2 Custom Field Manager
 */
if (!function_exists('dci_get_tipologia_articoli_options')) {
	require get_template_directory() . '/inc/cmb2.php';
	require get_template_directory() . '/inc/backend-template.php';
}

/**
 * Utils functions
 */
require get_template_directory() . '/inc/utils.php';

/**
 * Breadcrumb class
 */
require get_template_directory() . '/inc/breadcrumb.php';

/**
 * Activation Hooks
 */
require get_template_directory() . '/inc/activation.php';

/**
 * Actions & Hooks
 */
require get_template_directory() . '/inc/actions.php';

/**
 * Gutenberg editor rules
 */
require get_template_directory() . '/inc/gutenberg.php';

/**
 * Welcome page
 */
require get_template_directory() . '/inc/welcome.php';

/**
 * main menu walker
 */
require get_template_directory() . '/walkers/main-menu.php';

/**
 * menu header right walker
 */
require get_template_directory() . '/walkers/menu-header-right.php';

/**
 * footer info walker
 */
require get_template_directory() . '/walkers/footer-info.php';

/**
 * Filters
 */
require get_template_directory() . '/inc/filters.php';

if (!function_exists('dci_setup')) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function dci_setup()
	{
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on Design Comuni Italia, use a find and replace
		 * to change 'design_comuni_italia' to the name of your theme in all the template files.
		 */
		load_theme_textdomain('design_comuni_italia', get_template_directory() . '/languages');


		load_theme_textdomain('easy-appointments', get_template_directory() . '/languages');

		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support('title-tag');

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support('post-thumbnails');

		// image size
		if (function_exists('add_image_size')) {
			add_image_size('article-simple-thumb', 500, 384, true);
			add_image_size('item-thumb', 280, 280, true);
			add_image_size('item-gallery', 730, 485, true);
			add_image_size('vertical-card', 190, 290, true);

			add_image_size('banner', 600, 250, false);
		}
	}
endif;
add_action('after_setup_theme', 'dci_setup');

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function dci_widgets_init()
{
}
add_action('widgets_init', 'dci_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function dci_scripts()
{

	wp_deregister_script('jquery');
	wp_register_script(
            'jquery',
            get_template_directory_uri() . '/assets/js/jquery-3.7.1.min.js',
            array(),
            '3.7.1',
            true
        );
	wp_enqueue_script('jquery');
	wp_enqueue_style('dci-bootstrap-italia-min', get_template_directory_uri() . '/assets/css/bootstrap-italia-comuni.min.css');

	wp_enqueue_style('dci-font', get_template_directory_uri() . '/assets/css/fonts.css');
	wp_enqueue_style('dci-wp-style', get_template_directory_uri() . "/style.css");
	wp_enqueue_style('tobii', get_template_directory_uri() . "/assets/css/tobii.min.css");

	wp_enqueue_script('dci-modernizr', get_template_directory_uri() . '/assets/js/modernizr.custom.js');
	wp_enqueue_script('tobii', get_template_directory_uri() . '/assets/js/tobii.min.js');

	wp_enqueue_style('dci-icons');

	// print css
	wp_enqueue_style('dci-print-style', get_template_directory_uri() . '/print.css', array(), '20190912', 'print');

	// footer
	//load Bootstrap Italia latest js if exists in node_modules
	if (file_exists(dirname(__FILE__) . DIRECTORY_SEPARATOR . '/node_modules/bootstrap-italia/dist/js/bootstrap-italia.bundle.min.js')) {
		wp_enqueue_script('dci-bootstrap-italia-min-js', get_template_directory_uri() . '/node_modules/bootstrap-italia/dist/js/bootstrap-italia.bundle.min.js', array(), false, true);
	} else {
		wp_enqueue_script('dci-bootstrap-italia-min-js', get_template_directory_uri() . '/assets/js/bootstrap-italia.bundle.min.js', array(), false, true);
	}
	wp_enqueue_script('dci-comuni', get_template_directory_uri() . '/assets/js/comuni.js', array(), dci_get_versione_script('comuni.js'), true);
	wp_add_inline_script('dci-comuni', 'window.wpRestApi = "' . get_rest_url() . '"', 'before');

	wp_enqueue_script('dci-jquery-easing', get_template_directory_uri() . '/assets/js/components/jquery-easing/jquery.easing.js', array(), false, true);
	wp_enqueue_script('dci-jquery-scrollto', get_template_directory_uri() . '/assets/js/components/jquery.scrollto/jquery.scrollTo.js', array(), false, true);
	wp_enqueue_script('dci-jquery-responsive-dom', get_template_directory_uri() . '/assets/js/components/ResponsiveDom/js/jquery.responsive-dom.js', array(), false, true);
	wp_enqueue_script('dci-jpushmenu', get_template_directory_uri() . '/assets/js/components/jPushMenu/jpushmenu.js', array(), false, true);
	wp_enqueue_script('dci-perfect-scrollbar', get_template_directory_uri() . '/assets/js/components/perfect-scrollbar-master/perfect-scrollbar/js/perfect-scrollbar.jquery.js', array(), false, true);
	wp_enqueue_script('dci-vallento', get_template_directory_uri() . '/assets/js/components/vallenato.js-master/vallenato.js', array(), false, true);
	wp_enqueue_script('dci-jquery-responsive-tabs', get_template_directory_uri() . '/assets/js/components/responsive-tabs/js/jquery.responsiveTabs.js', array(), false, true);
	wp_enqueue_script('dci-fitvids', get_template_directory_uri() . '/assets/js/components/fitvids/jquery.fitvids.js', array(), false, true);
	wp_enqueue_script('dci-sticky-kit', get_template_directory_uri() . '/assets/js/components/sticky-kit-master/dist/sticky-kit.js', array(), false, true);

	wp_enqueue_script('dci-jquery-match-height', get_template_directory_uri() . '/assets/js/components/jquery-match-height/dist/jquery.matchHeight.js', array(), false, true);

	if (is_singular(array("servizio", "unita_organizzativa", "luogo", "evento", "scheda_progetto", "post", "circolare", "indirizzo")) || is_archive() || is_search() || is_post_type_archive("luogo")) {
		wp_enqueue_script('dci-leaflet-js', get_template_directory_uri() . '/assets/js/components/leaflet/leaflet.js', array(), false, true);
	}

	if (is_singular(array("evento", "scheda_progetto")) || is_home() || is_archive()) {
		wp_enqueue_script('dci-clndr-json2', get_template_directory_uri() . '/assets/js/components/clndr/json2.js', array(), false, false);
		wp_enqueue_script('dci-clndr-moment', get_template_directory_uri() . '/assets/js/components/clndr/moment.js', array(), false, false);
		wp_enqueue_script('dci-clndr-underscore', get_template_directory_uri() . '/assets/js/components/clndr/underscore.js', array(), false, false);
		wp_enqueue_script('dci-clndr-clndr', get_template_directory_uri() . '/assets/js/components/clndr/clndr.js', array(), false, false);
		wp_enqueue_script('dci-clndr-it', get_template_directory_uri() . '/assets/js/components/clndr/it.js', array(), false, false);
	}

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
	wp_enqueue_script('dci-argomenti', get_template_directory_uri() . '/assets/js/argomenti.js', array('jquery'), null, true);
	$ajax_url = admin_url('admin-ajax.php');
	$inline_script = "
		var myAjax = {
			'ajaxurl': '{$ajax_url}'
		};
	";
	wp_add_inline_script('dci-argomenti', $inline_script);
	wp_enqueue_script('dci-argomenti_card', get_template_directory_uri() . '/assets/js/argomenti_card.js', array(), false, false);
	wp_enqueue_script('dci-ordering-results', get_template_directory_uri() . '/assets/js/ordering.js', array(), false, false);

}
add_action('wp_enqueue_scripts', 'dci_scripts');

function load_eventi_page($posts) {

		$page_current = isset($_POST['pagina_card']) ? intval($_POST['pagina_card']) : 1;
		$post_per_page = max(0, intval($_POST['post_per_page'] ?? 0)) ?: 9;

		$eventi = [];
        $oggi_timestamp = time();

		usort($posts, function($a, $b) {
            $data_inizio_a = get_post_meta($a->ID, '_dci_evento_data_orario_inizio', true);
            $data_inizio_b = get_post_meta($b->ID, '_dci_evento_data_orario_inizio', true);
            return $data_inizio_a <=> $data_inizio_b;
        });

		foreach($posts as $evento){
			$start_timestamp = get_post_meta($evento->ID, '_dci_evento_data_orario_inizio', true);
			$end_timestamp = get_post_meta($evento->ID, '_dci_evento_data_orario_fine', true);
			if($start_timestamp >= $oggi_timestamp || $end_timestamp >= $oggi_timestamp){
				array_push($eventi, $evento);
			}
		}

        $total_eventi = count($eventi);

        if ($total_eventi <= $post_per_page) {
            $eventi_visibili = $eventi;
        } else {
            $offset_eventi = ($page_current - 1) * $post_per_page;
            $eventi_visibili = array_slice($eventi, $offset_eventi, $post_per_page);
        }

        ob_start();
            foreach ($eventi_visibili as $evento) {
                $post = get_post($evento->ID);
                $args = ["post" => $post];
                get_template_part("template-parts/evento/card-full", "", $args);
            }
        $html = ob_get_clean();
		
        return [
			'cards' => $html,
			'total_events' => $total_eventi
		];
}

add_action('wp_ajax_load_eventi_page', 'load_eventi_page');
add_action('wp_ajax_nopriv_load_eventi_page', 'load_eventi_page');

function load_notizie_page($posts) {

    ob_start();

		foreach ($posts as $post) {
			$scheda = $post;
			$args = ["scheda" => $scheda];
			get_template_part("template-parts/home/notizia-evidenza", "", $args);
		}
	$html = ob_get_clean();

    return $html;
}

add_action('wp_ajax_load_notizie_page', 'load_notizie_page');
add_action('wp_ajax_nopriv_load_notizie_page', 'load_notizie_page');

function load_card_page() {
	$term = $_POST['term'];
    $post_type = isset($_POST['post_type']) ? $_POST['post_type'] : 'argomenti-griglia';
	$page_current = isset($_POST['pagina_card']) ? intval($_POST['pagina_card']) : 1;
	$post_per_page = max(0, intval($_POST['post_per_page'] ?? 0)) ?: 9;
    if (isset($term, $post_type, $page_current)) {

		if ($page_current <= 0) {
			wp_send_json_error(['message' => 'Pagina non valida']);
			return;
		}

        $offset = ($page_current - 1) * $post_per_page;

        if ($post_type == 'evento') {
            // filtro per data e paginazione sono in load_eventi_page
            $posts = dci_get_posts_by_term_by_date('evento', 'argomenti', $term);
            $posts_total = count($posts);
        } else {
            $query = dci_get_paged_grouped_posts_by_term($post_type, 'argomenti', $term, $post_per_page, $page_current);
            $posts = $query->posts;
            $posts_total = $query->found_posts;
        }

        $content = [];
        if ($posts && is_array($posts) && count($posts) > 0){

			if($post_type == 'novita'){
				$content = load_notizie_page($posts);
			}else if($post_type == 'evento'){
				$response = load_eventi_page($posts);
				$content = $response['cards'];
				$posts_total = $response['total_events'];
			}else{
				$content = get_card_content($posts);
			}
        }

        if (!empty($content)) {
            wp_send_json_success([
				'data' => $content,
				'page_count' => $post_per_page,
				'posts_total' => $posts_total,
				'offset' => $offset,
				'total_pages' => ceil($posts_total / $post_per_page),
				'current_page' => $page_current
			]);
        } else {
            wp_send_json_error(['message' => 'Nessun risultato']);
        }
    } else {
        wp_send_json_error(['message' => 'Parametri mancanti']);
    }
}
add_action('wp_ajax_load_card_page', 'load_card_page');
add_action('wp_ajax_nopriv_load_card_page', 'load_card_page');

function get_card_content($card_visibili){
	$content = [];
	foreach ($card_visibili as $post) {
					
		if($post->post_type != 'domanda_frequente'){
					
			$index = 0;
			$card_title = $post->post_title;
			$descrizione_breve = dci_get_meta("descrizione_breve", '', $post->ID);
			$img = get_the_post_thumbnail_url($post) ?? '';
			$tipo = '';

			switch ($post->post_type) {
				case 'luogo':
					$descrizione_breve = dci_get_meta("indirizzo", '', $post->ID);
					$tipo = ('
						<span class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase text-primary">
						Luogo
						</span>
					');
				break;
				
				case 'servizio':
					$categorie = get_the_terms($post->ID, 'categorie_servizio');
					if (is_array($categorie) && count($categorie)) {
						$count = 1;
						foreach ($categorie as $categoria) {
							$tipo .= $count == 1 ? '' : ' - ';
							$tipo .= '<a class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase" href="'.get_term_link($categoria->term_id).'">';
							$tipo .=  $categoria->name ; 
							$tipo .= '</a>';
							++$count;
						}
					}
				break;
				
				case 'unita_organizzativa':
					$tipo_organizzazione = get_the_terms($post->ID, 'tipi_unita_organizzativa');
					$tipo = ('
						<span class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase text-primary">'.
						$tipo_organizzazione[0]->name.
						'</span>
					');
				break;
				
				case 'sito_tematico':
					$post->guid = dci_get_meta("link", '_dci_sito_tematico_', $post->ID);
					$tipo = ('
						<span class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase text-primary">
						Sito tematico
						</span>
					');
				break;

				case 'documento_pubblico':
					$tipo = ('
						<span class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase text-primary">
						Documento
						</span>
					');
				break;
				case "page":
					$descrizione_breve = dci_get_meta('descrizione','_dci_page_',$post->ID);
					$tipo = ('
						<span class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase text-primary">
						Pagina
						</span>
					');
				break;
			}

			$tipo = preg_replace('/\r|\n|\t/', '', $tipo);
			$tipo = trim($tipo);
				 
			$content[] = [
				'title' => $card_title ?? false,
				'desc' => $descrizione_breve ?? false,
				'head' => $tipo ?? false,
				'link' => $post->guid ?? false,
				'img' => $img ?? false
			];

			$index++;
		}
	}
	return $content;
}
add_action('wp_ajax_get_card_content', 'get_card_content');
add_action('wp_ajax_nopriv_get_card_content', 'get_card_content');

function add_menu_link_class($atts, $item, $args)
{
	if (property_exists($args, 'link_class')) {
		$atts['class'] = $args->link_class;
	}
	return $atts;
}
add_filter('nav_menu_link_attributes', 'add_menu_link_class', 1, 3);

function add_menu_list_item_class($classes, $item, $args)
{
	if (property_exists($args, 'list_item_class')) {
		$classes[] = $args->list_item_class;
	}
	return $classes;
}
add_filter('nav_menu_css_class', 'add_menu_list_item_class', 1, 3);

function max_nav_items($sorted_menu_items, $args)
{
	if (property_exists($args, 'li_slice')) {
		$slice = $args->li_slice;
		$items = array();
		foreach ($sorted_menu_items as $item) {
			if ($item->menu_item_parent != 0) continue;
			$items[] = $item;
		}
		$items = array_slice($items, $slice[0], $slice[1]);
		foreach ($sorted_menu_items as $key => $one_item) {
			if ($one_item->menu_item_parent == 0 && !in_array($one_item, $items)) {
				unset($sorted_menu_items[$key]);
			}
		}
	}
	return $sorted_menu_items;
}
add_filter("wp_nav_menu_objects", "max_nav_items", 10, 2);

function console_log($output, $msg = "log")
{
	echo '<script> console.log("' . $msg . '",' . json_encode($output) . ')</script>';
};

function get_parent_template()
{
	return basename(get_page_template_slug(wp_get_post_parent_id(get_the_id())) ?: '');
}

function custom_upload_mimes($existing_mimes = array())
{
	// add extension to the array
	unset($existing_mimes['css']);
	!isset($existing_mimes['css']) and $existing_mimes['css'] = 'text/css';
	return $existing_mimes;
}
add_filter('upload_mimes', 'custom_upload_mimes');


// BEGIN menu item image

function menu_item_desc($item_id, $item)
{
	wp_enqueue_media();
	wp_enqueue_script( 'dci-custom-media-upload', get_template_directory_uri() . '/inc/admin-js/custom-media-upload.js', ['jquery']);

	$imgid = get_post_meta($item_id, 'menu_item_logo', true);

	if ($imgid)
		$img = wp_get_attachment_url($imgid);
?>
	<br>
	<p>
		<label id="menu_item_logo[<?= $item_id ?>]_label" for="menu_item_logo[<?= $item_id ?>]">Logo</label><br>
		<img style="<?= $imgid ? '':'display: none' ?>" id="menu_item_logo[<?= $item_id ?>]_image" src="<?= $img ?>" width="160px" /><br />
		<input type="hidden" value="<?= $imgid ?>" class="regular-text process_custom_images" id="menu_item_logo[<?= $item_id ?>]" name="menu_item_logo[<?= $item_id ?>]">
		<button class="set_custom_image button" id="menu_item_logo[<?= $item_id ?>]_button">Scegli immagine</button>
		<button style="<?= $imgid ? '':'display: none' ?>" class="remove_custom_image button" id="menu_item_logo[<?= $item_id ?>]_remove_button">Rimuovi immagine</button>
	</p>
<?php
}
add_action('wp_nav_menu_item_custom_fields', 'menu_item_desc', 10, 2);

function save_menu_item_desc($menu_id, $menu_item_db_id)
{
	if (isset($_POST['menu_item_logo'][$menu_item_db_id])) {
		$sanitized_data = sanitize_text_field($_POST['menu_item_logo'][$menu_item_db_id]);
		update_post_meta($menu_item_db_id, 'menu_item_logo', $sanitized_data);
	} else {
		delete_post_meta($menu_item_db_id, 'menu_item_logo');
	}
}
add_action('wp_update_nav_menu_item', 'save_menu_item_desc', 10, 2);

// END menu item image


 // Restituisce il formato e le dimensioni di un allegato
function getFileSizeAndFormat($url, $attachment_id = 0) {
    $percorso = parse_url($url);
    $percorso = isset($percorso["path"]) ? substr($percorso["path"], 0, -strlen(pathinfo($url, PATHINFO_BASENAME))) : '';
    $file = $attachment_id ? get_attached_file($attachment_id) : false;

    if ($file && file_exists($file)) {
        $content_length = filesize($file);
    } else {
        // File non presente sul server (es. storage esterno): chiede la dimensione via HTTP
        $response = wp_remote_head($url);

        if (is_wp_error($response)) {
            return 'Errore nel recupero delle informazioni del file';
        }

        $headers = wp_remote_retrieve_headers($response);
        $content_length = isset($headers['content-length']) ? intval($headers['content-length']) : 0;
    }

    $base = log($content_length, 1024);
    $suffixes = array('', 'Kb', 'Mb', 'Gb', 'Tb');
    $size_formatted = round(pow(1024, $base - floor($base)), 2) . ' ' . $suffixes[floor($base)];

    $info_file = pathinfo($url);
    $file_format = strtoupper(isset($info_file['extension']) ? $info_file['extension'] : '');

    return $file_format . ' ' . $size_formatted;
}

/*
 * Set post views count using post meta
 */
function set_views($post_ID) {
	$key = 'views';
	$count = get_post_meta($post_ID, $key, true); //retrieves the count

	if($count == ''){ //check if the post has ever been seen

		//set count to 0
		$count = 0;

		//just in case
		delete_post_meta($post_ID, $key);

		//set number of views to zero
		add_post_meta($post_ID, $key, '0');

	} else{ //increment number of views
		$count++;
		update_post_meta($post_ID, $key, $count);
	}
}

//keeps the count accurate by removing prefetching
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);


/**
 * Aggiunge una pagina di menu "Utilities" in WordPress Admin.
 */
add_action( 'admin_menu', 'dci_add_utilities_admin_page' );
function dci_add_utilities_admin_page() {
    add_menu_page(
       'Strumenti del tema ESA',
       'Strumenti del tema ESA', 
       'manage_options',
       'dci_data_migration_utilities',  
       'dci_render_utilities_page_content', 
       'dashicons-admin-tools',
       80
    );
}

/**
 * Renderizza il contenuto per la pagina di Utilities.
 */
function dci_render_utilities_page_content() {
    ?>
    <div class="wrap migrations">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        <p><?='Utilizza questa pagina per eseguire operazioni di migrazione dati su tutti i post.'?></p>

        <div id="dci-migration-controls">
            <h2><?='Migrazione Incarico-Unità Organizzativa > Incarico-Unità Organizzative (Versione DCI 1.10.4 - Revisione 17)'?></h2>
            <p>
                <?='Questa operazione cercherà in tutti i post di tipo <strong>Incarico</strong> il vecchio campo "Unità Organizzativa" (singolo) e trasferirà il suo valore al nuovo campo "Unità Organizzative" (multiplo), se non già presente.'?>
            </p>
            <p>
                <strong><?='Attenzione:'?></strong> <?='Questa operazione potrebbe richiedere del tempo su siti con molti post. Si consiglia di eseguire un backup del database prima di procedere.'?>
            </p>

            <button class="button button-primary start-bulk-migration-button" data-type="uo">
                <?='Avvia Migrazione Massiva Unità Organizzative'?>
            </button>

            <h2><?='Migrazione Contenuti in evidenza > Schede in evidenza (Versione DCI 1.12.2 - Revisione 1)'?></h2>
			<p>
                <?='Questa operazione cercherà tutti i contenuti in evidenza con il vecchio meccanismo e li trasferirà nel nuovo.'?>
            </p>

			<button class="button button-primary start-bulk-migration-button" data-type="evidenza">
                <?='Avvia Migrazione Massiva dei contenuti in evidenza '?>
            </button>
        </div>
			
        <span id="dci-bulk-migration-spinner" class="spinner" style="float: none; visibility: hidden; margin-left: 5px;"></span>

        <div id="dci-migration-feedback" style="margin-top: 20px; padding: 15px; border: 1px solid #ccd0d4; background-color: #f6f7f7; display: none;">
            <h3><?='Risultati Migrazione:'?></h3>
            <div id="dci-migration-results-content"></div>
        </div>
    </div>

	<hr style="margin: 40px 0;">

	<h2><?php _e('Esporta / Importa Ruoli Members', 'dci'); ?></h2>
	<p><?php _e('Scarica la configurazione dei ruoli attuale o caricala da un file JSON.', 'dci'); ?></p>

	<div style="display: flex; gap: 20px; background: #fff; padding: 20px; border: 1px solid #ccd0d4;">
		<div style="flex: 1; border-right: 1px solid #eee; padding-right: 20px;">
			<h3><?php _e('Esportazione', 'dci'); ?></h3>
			<p><?php _e('Genera un file contenente tutti i ruoli e i relativi permessi.', 'dci'); ?></p>
			<a href="<?php echo esc_url( admin_url('admin.php?page=dci_data_migration_utilities&action=dci_export_roles&_wpnonce=' . wp_create_nonce('dci_export_nonce')) ); ?>" class="button button-secondary">
				<?php _e('Scarica JSON Ruoli', 'dci'); ?>
			</a>
		</div>

		<div style="flex: 1; padding-left: 20px;">
			<h3><?php _e('Importazione', 'dci'); ?></h3>
			<p><?php _e('Seleziona un file JSON precedentemente esportato.', 'dci'); ?></p>
			<form method="post" enctype="multipart/form-data">
				<?php wp_nonce_field( 'dci_import_roles_action', 'dci_import_roles_nonce' ); ?>
				<input type="file" name="dci_roles_file" accept=".json" required>
				<br><br>
				<input type="submit" name="dci_import_submit" class="button button-primary" value="<?php _e('Avvia Importazione Ruoli', 'dci'); ?>">
			</form>
		</div>
	</div>

    <?php
}

/**
 * Accoda lo script JavaScript per la pagina di utilities.
 */
add_action( 'admin_enqueue_scripts', 'dci_enqueue_utilities_page_scripts' );
function dci_enqueue_utilities_page_scripts( $hook_suffix ) {
    // Accoda lo script solo per la nostra pagina di utilities
    if ( 'toplevel_page_dci_data_migration_utilities' !== $hook_suffix ) {
        return;
    }

    // Assumendo che lo script si trovi in 'inc/admin-js/bulk_migration.js' del tuo tema
    // Modifica il percorso se necessario.
    $script_path = get_template_directory_uri() . '/inc/admin-js/bulk_migration.js';
    $script_version = '1.0.1'; // Cambia per invalidare la cache

    wp_enqueue_script(
        'dci-bulk-migration-script',
        $script_path,
        array( 'jquery' ),
        $script_version,
        true
    );

    // Passa dati allo script, come il nonce per AJAX e l'action hook
    wp_localize_script(
        'dci-bulk-migration-script',
        'dci_bulk_migration_params',
        array(
			'uo' =>
				array (
					'ajax_url'      => admin_url( 'admin-ajax.php' ),
					'nonce'         => wp_create_nonce( 'dci_bulk_migration_nonce' ),
					'action'        => 'dci_perform_uo_bulk_migration',
					'text_processing' => 'Elaborazione in corso...',
					'text_error'    => 'Si è verificato un errore. Controlla la console del browser per i dettagli.'
				),
			'evidenza' =>
				array (
					'ajax_url'      => admin_url( 'admin-ajax.php' ),
					'nonce'         => wp_create_nonce( 'dci_bulk_migration_nonce' ),
					'action'        => 'dci_perform_evidenza_bulk_migration',
					'text_processing' => 'Elaborazione in corso...',
					'text_error'    => 'Si è verificato un errore. Controlla la console del browser per i dettagli.'			
				)
        )
    );
}

/**
 * Gestore AJAX per l'operazione di migrazione massiva UO
 */
add_action( 'wp_ajax_dci_perform_uo_bulk_migration', 'dci_ajax_perform_uo_bulk_migration_handler' );
function dci_ajax_perform_uo_bulk_migration_handler() {
    // Verifica Nonce e permessi utente
    check_ajax_referer( 'dci_bulk_migration_nonce', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( 'Non hai i permessi per eseguire questa operazione.', 403 );
        return;
    }

    $meta_prefix = '_dci_incarico_';

    $old_meta_key = $meta_prefix . 'unita_organizzativa';
    $new_meta_key = $meta_prefix . 'incarico_unita_organizzative';

    $post_types_to_process = array('incarico');

    $args = array(
        'post_type'      => $post_types_to_process,
		'posts_per_page' => -1, // Processa tutti i post corrispondenti
        'post_status'    => 'any', // Considera tutti gli stati dei post
        'meta_query'     => array(
            array(
                'key'     => $old_meta_key,
                'compare' => 'EXISTS', // Processa solo i post che hanno il vecchio meta key
            ),
        ),
        'fields'         => 'ids',
    );

    $post_ids = get_posts( $args );

    $processed_count = 0;
    $updated_count = 0;
    $already_migrated_count = 0;
    $no_value_old_field_count = 0;
    $errors = array();

    if ( empty( $post_ids ) ) {
        wp_send_json_success( array(
            'message' => 'Nessun post trovato con il vecchio campo meta da migrare.',
            'stats'   => array(
                'processed' => $processed_count,
                'updated'   => $updated_count,
                'already_migrated' => $already_migrated_count,
                'no_value_old_field' => $no_value_old_field_count,
            )
        ) );
        return;
    }

    foreach ( $post_ids as $post_id ) {
        $processed_count++;
        $old_value = get_post_meta( $post_id, $old_meta_key, true );

        if ( empty( $old_value ) ) {
            // Il meta key esiste ma il valore è vuoto
            $no_value_old_field_count++;
            continue;
        }

        $new_values_array = get_post_meta( $post_id, $new_meta_key, true );
        if ( ! is_array( $new_values_array ) ) {
            $new_values_array = array();
        }

        // Rimuovi eventuali valori vuoti dall'array esistente
        $new_values_array = array_filter( $new_values_array, function($value) {
            return !empty($value);
        });

        if ( ! in_array( $old_value, $new_values_array ) ) {
            $new_values_array[] = $old_value;
            $update_result = update_post_meta( $post_id, $new_meta_key, $new_values_array );
            if ( false === $update_result ) {
                $errors[] = sprintf( 'Errore durante l\'aggiornamento del post ID %d.', $post_id );
            } else {
                $updated_count++;
            }
        } else {
            $already_migrated_count++;
        }
    }

    $response_message = sprintf(
        'Migrazione completata. Post processati: %d. Post aggiornati: %d. Valori già migrati/presenti: %d. ',
        $processed_count,
        $updated_count,
        $already_migrated_count,
        $no_value_old_field_count
    );

    if ( ! empty( $errors ) ) {
        $response_message .= "\n" . 'Si sono verificati alcuni errori:' . "\n" . implode( "\n", $errors );
        wp_send_json_error( array(
            'message' => $response_message,
            'stats'   => array(
                'processed' => $processed_count,
                'updated'   => $updated_count,
                'already_migrated' => $already_migrated_count,
                'no_value_old_field' => $no_value_old_field_count,
                'errors'    => count($errors)
            )
        ) );
    } else {
        wp_send_json_success( array(
            'message' => $response_message,
            'stats'   => array(
                'processed' => $processed_count,
                'updated'   => $updated_count,
                'already_migrated' => $already_migrated_count,
                'no_value_old_field' => $no_value_old_field_count,
            )
        ) );
    }
}





/**
 * Vecchia home: da eliminare, vedi dci_converti_home_sezioni().
 * Gestore AJAX per l'operazione di migrazione massiva EVIDENZA.
 */
add_action( 'wp_ajax_dci_perform_evidenza_bulk_migration', 'dci_ajax_perform_evidenza_bulk_migration_handler' );
function dci_ajax_perform_evidenza_bulk_migration_handler() {
	
	check_ajax_referer( 'dci_bulk_migration_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'Non hai i permessi per eseguire questa operazione.', 403 );
		return;
	}

	$old_schede_ids = dci_get_option('schede_evidenziate', 'homepage');
	$new_schede_group = dci_get_option('schede_evidenza', 'homepage');

	$processed_count = 0;
	$updated_count = 0;
	$already_migrated_count = 0;
	$no_value_old_field_count = 0;
	$errors = array();
	
	if ( ! is_array( $new_schede_group ) ) {
		$new_schede_group = array();
	}

	if ( empty( $old_schede_ids ) || ! is_array( $old_schede_ids ) ) {
		wp_send_json_success( array(
			'message' => 'Nessun contenuto in evidenza trovato con il vecchio metodo da migrare.',
			'stats'   => array(
				'processed' => 0,
				'updated'   => 0,
				'already_migrated' => count($new_schede_group),
				'no_value_old_field' => 0,
			)
		) );
		return;
	}

	$new_schede_post_ids = array();
	foreach ( $new_schede_group as $group_item ) {
		if ( isset( $group_item['tipo_evidenza'] ) && $group_item['tipo_evidenza'] === 'content' && ! empty( $group_item['contenuto_evidenza'] ) && is_array( $group_item['contenuto_evidenza'] ) ) {
			$new_schede_post_ids[] = reset( $group_item['contenuto_evidenza'] );
		}
	}
	
	$processed_count = count( $old_schede_ids );
	$items_were_added = false; 

	foreach ( $old_schede_ids as $old_post_id ) {
		if ( empty( $old_post_id ) ) {
			$no_value_old_field_count++;
			continue;
		}
		
		$old_post_id = intval($old_post_id);

		if ( ! in_array( $old_post_id, $new_schede_post_ids ) ) {
			$new_schede_group[] = array(
				'tipo_evidenza'      => 'content',
				'contenuto_evidenza' => array( (string) $old_post_id ),
				'termine_evidenza'   => '',
				'expiration'         => '',
			);
			$updated_count++;
			$items_were_added = true; 
		} else {
			$already_migrated_count++;
		}
	}
	
	if ( $items_were_added ) {
		$update_result = cmb2_update_option( "homepage", "schede_evidenza", $new_schede_group );
	
		if ( false === $update_result ) {
			$errors[] = 'Errore critico durante il salvataggio dei nuovi dati nella tabella options.';
		}
	}

	$response_message = sprintf(
		'Migrazione completata. Contenuti processati: %d. Contenuti aggiornati: %d. Contenuti già migrati/presenti: %d. Contenuti con valore vuoto ignorati: %d.',
		$processed_count,
		$updated_count,
		$already_migrated_count,
		$no_value_old_field_count
	);

	if ( ! empty( $errors ) ) {
		$response_message .= "\n" . 'Si sono verificati alcuni errori:' . "\n" . implode( "\n", $errors );
		wp_send_json_error( array(
			'message' => $response_message,
			'stats'   => array(
				'processed' => $processed_count,
				'updated'   => $updated_count,
				'already_migrated' => $already_migrated_count,
				'no_value_old_field' => $no_value_old_field_count,
				'errors'    => count($errors)
			)
		) );
	} else {
		wp_send_json_success( array(
			'message' => $response_message,
			'stats'   => array(
				'processed' => $processed_count,
				'updated'   => $updated_count,
				'already_migrated' => $already_migrated_count,
				'no_value_old_field' => $no_value_old_field_count,
			)
		) );
	}
}

/**
 * Gestisce l'esportazione e l'importazione dei ruoli al caricamento della pagina admin.
 */
add_action( 'admin_init', 'dci_handle_roles_migration_logic' );
function dci_handle_roles_migration_logic() {
    if ( isset( $_GET['action'] ) && $_GET['action'] === 'dci_export_roles' ) {
        check_admin_referer( 'dci_export_nonce' );

        if ( ! current_user_can( 'manage_options' ) ) return;

        $ruoli = wp_roles()->roles;
        $json_data = json_encode( $ruoli, JSON_PRETTY_PRINT );
        
        $nome = sanitize_title( get_bloginfo( 'name' ) );
        
        if ( empty( $nome ) ) {
            $nome = 'ipab';
        }

        $filename = 'roles_export_' . $nome . '_' . date('Y-m-d') . '.json';

        header( 'Content-Type: application/json' );
        header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
        header( 'Content-Length: ' . strlen( $json_data ) );
        echo $json_data;
        exit;
    }

    if ( isset( $_POST['dci_import_submit'] ) ) {
        if ( ! isset( $_POST['dci_import_roles_nonce'] ) || ! wp_verify_nonce( $_POST['dci_import_roles_nonce'], 'dci_import_roles_action' ) ) {
            wp_die('Errore di sicurezza.');
        }

        if ( ! current_user_can( 'manage_options' ) ) return;

        if ( ! empty( $_FILES['dci_roles_file']['tmp_name'] ) ) {
            $file_path = $_FILES['dci_roles_file']['tmp_name'];
            $json_content = file_get_contents( $file_path );
            $ruoli_da_importare = json_decode( $json_content, true );

            if ( is_array( $ruoli_da_importare ) ) {
                foreach ( $ruoli_da_importare as $slug => $dettagli ) {
                    if ( ! isset( $dettagli['name'], $dettagli['capabilities'] ) || ! is_array( $dettagli['capabilities'] ) ) continue;
                    if ( ! get_role( $slug ) ) {
                        add_role( $slug, $dettagli['name'], $dettagli['capabilities'] );
                    } else {
                        $role_object = get_role( $slug );
                        foreach ( $dettagli['capabilities'] as $cap => $grant ) {
                            $role_object->add_cap( $cap, $grant );
                        }
                    }
                }
                add_action( 'admin_notices', function() {
                    echo '<div class="updated notice is-dismissible"><p>Ruoli importati/aggiornati con successo!</p></div>';
                });
            }
        }
    }
}