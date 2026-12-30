<?php
global $procedura;

if ($procedura->post_status == "publish") {
    ?>
    <div class="col-12 col-lg-6">
        <div class="cmp-card-latest-messages card-wrapper">
            <div class="card shadow-sm px-4 py-2 rounded border border-light">
                <div class="card-body px-0 py-3">
                    <h3 class="green-title-big t-primary">
                        <a class="text-decoration-none" href="<?php echo get_permalink($procedura->ID); ?>"><?php echo $procedura->post_title; ?></a>
                    </h3>
                    <p class="mb-1 text-paragraph">
                        <?php echo dci_get_meta('descrizione_breve', '_dci_procedura_', $procedura->ID); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php
}
