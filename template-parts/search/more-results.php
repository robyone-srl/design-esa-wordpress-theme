<?php 
global $the_query, $load_posts, $wp_the_query, $load_card_type, $additional_filter, $filter_ids, $label, $label_no_more, $tax_query, $classes, $order_values, $title_level, $filter_value, $filters;

if (!$the_query) $the_query = $wp_query;
if (!$load_posts) $load_posts = 10;

//set default labels & classes
if (!$label) $label = 'Carica altri risultati';
if (!$label_no_more) $label_no_more = 'Nessun altro risultato';
if (!$classes) $classes = 'btn btn-outline-primary pt-15 pb-15 pl-90 pr-90 mb-30 mb-lg-50 full-mb text-button';

$_GET_sanitized = map_deep( wp_unslash( $_GET ), 'sanitize_text_field' );
$query_params = json_encode($_GET_sanitized);
$additional_filter = json_encode($additional_filter);
$tax_query = json_encode($tax_query);
$filter_ids = json_encode($filter_ids);
$filters = json_encode($filters);

$query = $the_query->query;
$post_types = isset($query['post_type']) ? $query['post_type'] : null;
if ( !$post_types ) $post_types = dci_get_sercheable_tipologie();

$post_types = json_encode( (array)$post_types );

$query_search = is_string($_GET_sanitized['search'] ?? null) ? dci_removeslashes($_GET_sanitized['search']) : null;
$query_params = http_build_query(array(
    'post_count' => absint($the_query->post_count),
    'load_posts' => absint($load_posts),
    'title_level' => absint($title_level),
    'search' => sanitize_text_field($query_search),
    'post_types' => $post_types,
    'load_card_type' => sanitize_key($load_card_type),
    'query_params' => $query_params,
    'additional_filter' => $additional_filter,
    'filter_ids' => $filter_ids,
    'filters' => $filters,
    'filter_value' => sanitize_text_field($filter_value),
    'tax_query' => $tax_query,
    'order_by' => $order_values["option"] ?? null
), '', '&', PHP_QUERY_RFC3986);

if($the_query->post_count < $the_query->found_posts) {
?> 
<div class="d-flex justify-content-center mt-4" id="load-more-btn">
    <?php if(get_parent_template() === 'servizi.php') {
        ?><button type="button"
            class="<?php echo esc_attr($classes); ?>" onclick='handleOnClick(`<?php echo esc_js($query_params); ?>`)'
            data-element="load-other-cards"
        >
    <?php } else {
        ?><button type="button"
            class="<?php echo esc_attr($classes); ?>" onclick='handleOnClick(`<?php echo esc_js($query_params); ?>`)'
        >
    <?php } ?>

    <span class=""><?php echo esc_html($label); ?></span>
    </button> 
</div>
<p class="text-center text-paragraph-regular-medium mt-4 mb-0 d-none" id="no-more-results">
    <?php echo esc_html($label_no_more); ?>
</p>
<?php } else { ?>
<p class="text-center text-paragraph-regular-medium mt-4 mb-0" id="no-more-results">
    <?php echo esc_html($label_no_more); ?>
</p>
<?php } ?>

<!-- Pagination -->
<!-- <nav class="pagination-wrapper" aria-label="Navigazione della pagina">
    <?php #echo dci_bootstrap_pagination(); ?>
</nav> -->