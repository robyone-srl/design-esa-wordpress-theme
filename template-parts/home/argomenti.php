<?php
$esiste = fn($id) => get_term((int) $id, 'argomenti') instanceof WP_Term;

$argomenti_evidenza = array_filter(($args['argomenti'] ?? []) ?: [], $esiste);
$altri_argomenti = array_filter(($args['argomenti_altri'] ?? []) ?: [], $esiste);
?>

<?php if ($argomenti_evidenza || $altri_argomenti) { ?>
<section id="evidenza<?= $args['suffisso_id'] ?? '' ?>" class="evidence-section">
    
<?php if ($argomenti_evidenza) { ?>
<div class="bg-primary pt-5 argomenti-titolo" style="<?php if (file_exists(get_stylesheet_directory() . '/assets/img/evidenza-header.png')) { ?>background-image: url('<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/img/evidenza-header.png');<?php } else { ?>background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/evidenza-header.png');<?php } ?>">
     <div class="container">
		<h2 class="text-white title-xlarge mb-3"><?= esc_html(($args['titolo'] ?? '') ?: "Argomenti in evidenza") ?></h2>
	 </div>
</div>

<div class="container">
	<div class="card-wrapper card-teaser-wrapper card-teaser-wrapper-equal card-teaser-block-3 card-overlapping-big">
		<?php foreach ($argomenti_evidenza as $argomento_id) {
			get_template_part("template-parts/home/scheda-argomento", null, ['argomento_id' => (int) $argomento_id]);
		} ?>
    </div>
</div>
<?php } ?>

<?php if ($altri_argomenti) { ?>
<div class="container mb-5">
    <div class="row pt-30">
        <div class="col-lg-10 col-xl-6 offset-lg-1 offset-xl-2">
            <div class="row d-lg-inline-flex">
                <div class="col-lg-3">
                    <h3 class="text-uppercase mb-3 title-xsmall-bold text u-grey-light">
                        Altri argomenti
                    </h3>
                </div>
                <div class="col-lg-9">
                    <ul class="d-flex flex-wrap gap-1">
                        <?php foreach ($altri_argomenti as $arg_id) {
                                $argomento = get_term((int) $arg_id, 'argomenti');
                                $url = get_term_link($argomento);
                        ?>
                        <li>
                            <a href="<?php echo $url ?>" class="chip chip-simple">
                                <span class="chip-label"><?php echo $argomento->name ?></span>
                            </a>
                        </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-10 col-xl-8 offset-lg-1 offset-xl-2 text-center">
            <a href="<?php echo dci_get_template_page_url("page-templates/argomenti.php"); ?>" class="btn btn-primary mt-40">Mostra tutti</a>
        </div>
    </div>
</div>
<?php } ?>

</section>
<?php } ?>