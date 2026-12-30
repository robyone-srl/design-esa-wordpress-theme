<?php
global $post;

//Per selezionare i contenuti in evidenza tramite configurazione
$procedure = array_filter(dci_get_option('procedure_evidenziate', 'procedure') ?: array(), fn($id) => get_post_status($id) === 'publish');

if ($procedure) {
?>
    <div class="py-5 bg-grey-dsk">
        <div class="container">
            <h2 class="title-xxlarge mb-4">Procedure in evidenza</h2>
            <div class="row g-4">
                <?php
                foreach ($procedure as $procedura_id) {
                    $post = get_post($procedura_id);
                    get_template_part("template-parts/procedura/card-full");
                }
                wp_reset_postdata();
                ?>
                <div class="d-flex justify-content-end">
                    <a href="#tutte-procedure" class="btn btn-outline-primary full-mb">
                        Tutte le procedure
                        <svg class="icon icon-primary icon-xs ml-10">
                            <use href="#it-arrow-right"></use>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
