<?php

$hero_image = $args['immagine'] ?? '';
$hero_title = $args['titolo'] ?? '';
$hero_description = $args['descrizione'] ?? '';
$hero_button_title = $args['pulsante_testo'] ?? '';
$hero_button_link = $args['pulsante_link'] ?? '';
$hero_align_center = ($args['allineamento'] ?? '') == 'center';

if ($hero_button_link)
    $hero_button_title = $hero_button_title ?: "Scopri";

$hero_any_text = $hero_title || $hero_description || $hero_button_link;


$containertype = $hero_title ? "section" : "div";

echo "<" . $containertype . ' class="it-hero-wrapper it-hero-small-size ' . ($hero_any_text ? ' it-dark it-overlay ' : '') . ( $hero_align_center ? ' it-text-centered ' : '') . '">';

if ($hero_image) { ?>
	<div class="img-responsive-wrapper">
		<div class="img-bg h-100 w-100" style="background-image:url('<?php echo $hero_image; ?>');"></div>
	</div>
<?php }
if ($hero_any_text) { ?>
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="it-hero-text-wrapper bg-dark px-0">
					<?php
		if ($hero_title) { ?>
					<h2><?= $hero_title ?></h2>
					<?php
						  } ?>
					<?php
		if ($hero_description) { ?>
					<p class="d-block"><?= $hero_description ?></p>
					<?php
								} ?>
					<?php
		if ($hero_button_link) { ?>
					<div class="it-btn-container"><a class="btn btn-sm <?= $hero_image ? 'btn-secondary' : 'btn-outline-primary' ?>" href="<?= $hero_button_link ?>"><?= $hero_button_title ?></a></div>
					<?php
								} ?>
				</div>
			</div>
		</div>
	</div>
    <?php
    } ?>
<?php echo "</" . $containertype . ">"; ?>