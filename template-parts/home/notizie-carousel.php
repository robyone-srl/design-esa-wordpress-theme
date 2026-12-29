<?php
['evidenza' => $post_evidenza, 'notizie' => $posts] = dci_get_home_notizie($args);
$titolo = $args['titolo'] ?? '';
$suffisso_id = $args['suffisso_id'] ?? '';

if ($post_evidenza) {
    array_unshift($posts, $post_evidenza);
}

if ($posts) {
?>
<section id="notizie<?= $suffisso_id ?>">
	<?php if ($titolo) { ?>
	<div class="container">
		<div class="row row-title pt-30 pt-lg-60 pb-3">
			<div class="col-12">
				<h2 id="primo-piano-news<?= $suffisso_id ?>" class="mb-lg-0"><?= esc_html($titolo) ?></h2>
			</div>
		</div>
	</div>
	<?php } else { ?>
	<h2 id="primo-piano-news<?= $suffisso_id ?>" class="visually-hidden">Notizie in primo piano</h2>
	<?php } ?>
	<div class="container px-0">
		<div class="it-carousel-wrapper it-carousel-landscape-abstract splide mw-100" data-bs-carousel-splide>
			<div class="splide__track pt-0 px-0">
				<ul class="splide__list">
					<?php
					foreach ($posts as $post) {
					?>
						<li class="splide__slide">
							<div class="it-single-slide-wrapper">
								<?php get_template_part("template-parts/home/notizia-hero"); ?>
							</div>
						</li>
					<?php
					}
					?>
				</ul>
			</div>
		</div>
	</div>
</section>
<?php
}
?>