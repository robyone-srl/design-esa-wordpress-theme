<?php
global $recurrence_index;

$quanti_eventi_mostrare = ($args['quanti_eventi_mostrare'] ?? 0) ?: 3;

$url_eventi = dci_get_template_page_url("page-templates/eventi.php");

$eventi_c = [];

$oggi_t = time();

$eventi = dci_get_eventi_calendar_array(30, ($args['tipi_evento'] ?? []) ?: []);
usort($eventi, fn($a, $b) => $a['_dci_evento_data_orario_inizio'] <=> $b['_dci_evento_data_orario_inizio']);

foreach($eventi as $evento){
	if($evento['_dci_evento_data_orario_inizio'] >= $oggi_t || $evento['_dci_evento_data_orario_fine'] >= $oggi_t)
		array_push($eventi_c, $evento);
}

$eventi_c = array_slice($eventi_c, 0, $quanti_eventi_mostrare);

if(count($eventi_c)){
?>
<section id="calendario<?= $args['suffisso_id'] ?? '' ?>">
	<div class="section section-muted pb-90 pb-lg-50 px-lg-5 pt-0">
		<div class="container">
			<div class="row row-title pt-5 pt-lg-60 pb-3">
				<div class="col-12 d-lg-flex justify-content-between">
					<h2 class="mb-lg-0"><?= esc_html(($args['titolo'] ?? '') ?: "Prossimi eventi") ?></h2>
				</div>
			</div>

			<div class="row g-4">
				<?php foreach($eventi_c as $evento){
					$post = get_post($evento['id']);
					$recurrence_index = $evento['indice_ricorrenza'] ?? -1;

					$load_card_type = "evento";  
					get_template_part("template-parts/evento/card-full");
				} ?>
				<div class="d-flex justify-content-end">

					<a href="<?= $url_eventi ?>" class="btn btn-outline-primary full-mb" aria-label="Mostra tutti gli eventi" data-element="live-button-events">
						Mostra tutti gli eventi
						<svg class="icon icon-primary icon-xs ml-10">
							<use href="#it-arrow-right"></use>
						</svg>
					</a>

				</div>
			</div>
		</div>
	</div>
</section>
<?php } ?>