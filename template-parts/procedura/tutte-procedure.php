<?php
global $the_query, $load_posts, $procedura, $load_card_type, $found_posts, $order_values, $post_type_multiple;

$load_posts = 4;
$query = isset($_GET['search']) ? dci_removeslashes($_GET['search']) : null;
$order_values = dci_get_order_values("post_title", "ASC", $_GET["order_by"] ?? null);
$post_terms = array_filter(array_map('absint', (array) ($_GET['post_terms'] ?? array())));

$args = array(
    's'              => $query,
    'posts_per_page' => dci_get_max_posts($load_posts),
    'post_type'      => ['procedura'],
    'post_status'    => 'publish',
    'order'          => $order_values["dir"],
    'orderby'        => $order_values["field"]
);

if ($post_terms) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'argomenti',
            'field'    => 'id',
            'terms'    => $post_terms
        )
    );
}

$the_query = new WP_Query($args);
?>

<div class="container py-5" id="tutte-procedure">
    <h2 class="title-xxlarge mb-4">Tutte le procedure</h2>
    <form role="search" id="search-form" method="get" class="search-form" action="#search-form">
        <div class="cmp-input-search mb-4">
            <div class="form-group autocomplete-wrapper mb-0">
                <div class="input-group">
                    <label for="autocomplete-two" class="visually-hidden">Cerca una parola chiave</label>
                    <input
                        type="search"
                        class="autocomplete form-control"
                        placeholder="Cerca una parola chiave"
                        id="autocomplete-two"
                        name="search"
                        value="<?php echo esc_attr($query); ?>"
                        data-bs-autocomplete="[]" />
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit" id="button-3">
                            Invio
                        </button>
                    </div>
                    <span class="autocomplete-icon" aria-hidden="true">
                        <svg class="icon icon-sm icon-primary" role="img" aria-labelledby="autocomplete-label">
                            <use href="#it-search"></use>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-3 mb-3">
                <?php get_template_part("template-parts/procedura/search-filter"); ?>
            </div>
            <div class="col-12 col-lg-9">
                <?php
                $found_posts = $the_query->found_posts;
                $post_type_multiple = "procedure trovate";

                get_template_part("template-parts/common/data-list-info-and-ordering");
                ?>
                <div class="row g-4" id="load-more">
                    <?php
                    $load_card_type = "procedura";
                    foreach ($the_query->posts as $procedura) {
                        get_template_part("template-parts/procedura/card");
                    }
                    ?>
                </div>
                <?php get_template_part("template-parts/search/more-results"); ?>
            </div>
        </div>
    </form>
</div>
