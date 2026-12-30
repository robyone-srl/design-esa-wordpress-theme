<?php
global $post;

$descrizione = dci_get_meta('descrizione_breve', '_dci_procedura_', $post->ID);
$img_url = get_the_post_thumbnail_url($post->ID, 'article-simple-thumb');
?>

<div class="col-lg-6 col-xl-4">
    <div class="card-wrapper shadow-sm rounded border border-light">
        <div class="card no-after rounded">
            <?php if ($img_url) { ?>
                <div class="img-responsive-wrapper">
                    <div class="card-img-bg rounded-top" style="background-image:url('<?php echo $img_url; ?>');"></div>
                </div>
            <?php } ?>
            <div class="card-body">
                <h3 class="card-title">
                    <a class="text-decoration-none" href="<?php echo get_permalink($post->ID); ?>">
                        <?php echo $post->post_title ?>
                    </a>
                </h3>
                <p class="card-text text-secondary pb-3">
                    <?php echo $descrizione; ?>
                </p>
                <a class="read-more t-primary text-uppercase"
                    href="<?php echo get_permalink($post->ID); ?>"
                    aria-label="Leggi di pi&ugrave; sulla pagina di <?php echo str_replace('"','',$post->post_title) ?>"
                >
                    <span class="text">Leggi di pi&ugrave;</span>
                    <svg class="icon icon-primary icon-xs ml-10">
                        <use href="#it-arrow-right"></use>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
