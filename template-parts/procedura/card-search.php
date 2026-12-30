<?php
global $post, $hideType;

$descrizione_breve = dci_get_meta('descrizione_breve', '_dci_procedura_', $post->ID);
$img = get_the_post_thumbnail_url($post);
?>
<div class="card card-teaser card-teaser-image card-flex no-after rounded shadow-sm border border-light mb-0 <?php echo $img ? '' : 'p-3'; ?>">
    <?php if ($img) { ?><div class="card-image-wrapper with-read-more"><?php } ?>
        <div class="content aling-top">
            <?php if (!$hideType) { ?>
                <div class="card-header border-0 pb-1">
                    <span class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase text-primary">Procedura</span>
                </div>
            <?php } ?>
            <div class="card-body px-3 pb-3 <?php echo !$hideType ? '' : 'pt-3'; ?>">
                <h4 class="card-title text-paragraph-medium u-grey-light">
                    <a class="text-decoration-none" href="<?= get_permalink($post) ?>"><?php echo $post->post_title; ?></a>
                </h4>
                <p class="text-paragraph-card u-grey-light m-0"><?php echo $descrizione_breve; ?></p>
            </div>
        </div>
        <?php if ($img) { ?>
            <div class="card-image card-image-rounded pb-5 img-bg" style="background-image:url('<?php echo $img; ?>');"></div>
        <?php } ?>
    <?php if ($img) { ?></div><?php } ?>
</div>
