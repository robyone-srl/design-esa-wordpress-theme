<?php
global $scheda;

['evidenza' => $post_evidenza, 'notizie' => $posts] = dci_get_home_notizie($args);
$titolo = $args['titolo'] ?? '';
$suffisso_id = $args['suffisso_id'] ?? '';
$tipi = empty($args['tipi_notizia']) ? [] : $args['tipi_notizia'];
$tipo = count($tipi) === 1 ? get_term(reset($tipi), 'tipi_notizia') : null;

$overlapping = "";

if ($post_evidenza || $posts) {
?>
<section id="notizie<?= $suffisso_id ?>">
    <!-- Tag section is opened in home.php -->
    <div class="section-content mb-5">
        <div class="container">
            <?php if ($titolo || !$post_evidenza) { ?>
                <div class="row row-title pt-30 pt-lg-60 pb-3">
                    <div class="col-12 d-lg-flex justify-content-between">
                        <h2 id="ultime-news<?= $suffisso_id ?>" class="mb-lg-0"><?= esc_html($titolo ?: 'Ultime notizie') ?></h2>
                    </div>
                </div>
            <?php } else { ?>
                <h2 id="novita-in-evidenza<?= $suffisso_id ?>" class="visually-hidden">Novità in evidenza</h2>
            <?php }
            if ($post_evidenza) {
                $overlapping = "card-overlapping";
                $post = $post_evidenza;
                get_template_part("template-parts/home/notizia-hero");
            }
            if ($posts) { ?>
                <div class="row mb-2">
                    <div class="card-wrapper <?php echo $overlapping; ?> card-teaser-wrapper card-teaser-wrapper-equal card-teaser-block-3">
                        <?php
                        foreach ($posts as $post) {
                            if ($post) {
								$scheda = $post;
                                get_template_part("template-parts/home/notizia-evidenza"); 
                            }
                        }
                        ?>
                    </div>
                </div>
                <div class="d-flex justify-content-start">
                    <a class="btn btn-outline-primary full-mb" href="<?= esc_url($tipo instanceof WP_Term ? get_term_link($tipo) : (dci_get_template_page_url("page-templates/novita.php") ?? "")) ?>">
                       Tutte le novità<?= $tipo instanceof WP_Term ? ': ' . esc_html($tipo->name) : '' ?>

                            <svg class="icon icon-primary icon-xs ml-10">
                                <use xlink:href="#it-arrow-right"></use>
                            </svg>
                       
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>