jQuery( document ).ready(function() {	
	// Home: una scheda in evidenza nuova eredita i campi nascosti di quella copiata
	jQuery(document).on('cmb2_add_row', function(event, newRow) {
		jQuery(newRow).find('select[name$="[tipo_evidenza]"]').trigger('change');
	});

	// Home: l'intestazione di ogni riga riporta la sezione scelta e il suo titolo
	var $sezioni = jQuery('.cmb-repeatable-group[data-groupid="home_sezioni"]');

	function aggiornaIntestazioni() {
		$sezioni.find('.cmb-repeatable-grouping').each(function() {
			var $sezione = jQuery(this).find('select[name$="[sezione]"]');
			var $titolo = jQuery(this).find('input[name$="[titolo]"]');
			var titolo = $titolo.attr('data-conditional-value').split(' ').includes($sezione.val()) ? $titolo.val() : '';
			jQuery(this).find('.cmb-group-title').text($sezione.find('option:selected').text() + (titolo ? ': ' + titolo : ''));
		});
	}

	if ($sezioni.length) {
		aggiornaIntestazioni();
		$sezioni.on('input change', aggiornaIntestazioni);
		jQuery(document).on('cmb2_add_row cmb2_remove_row cmb2_shift_rows_complete', aggiornaIntestazioni);
	}
});