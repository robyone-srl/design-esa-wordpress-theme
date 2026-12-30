<?php

/**
 * Procedura template file
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Design_Comuni_Italia
 */

get_header();
?>
<main>
    <?php
    while (have_posts()) :
        the_post();
        set_views($post->ID);

        // prefix: _dci_procedura_
        $descrizione_breve = dci_get_meta("descrizione_breve");
        $destinatari = dci_get_wysiwyg_field("a_chi_e_rivolto");
        $descrizione = dci_get_wysiwyg_field("descrizione_estesa");
        $come_fare_intro = dci_get_wysiwyg_field("cosa_serve_introduzione");
        $come_fare_list = dci_get_meta("come_fare_list");
        $more_info = dci_get_wysiwyg_field("ulteriori_informazioni");
        $argomenti = get_the_terms($post, 'argomenti');
        $fasi_gruppo = array_filter(dci_get_meta("fasi_raggruppate") ?: array(), fn($riga) => !empty($riga['fase_selezionata']) && get_post_status($riga['fase_selezionata']) === 'publish');
        $mostra_come_fare = $come_fare_intro || $come_fare_list || $fasi_gruppo;

        $servizi_inclusi = dci_get_meta("servizi_inclusi");
        $documenti = dci_get_meta("documenti");
        $unita_responsabile = dci_get_meta("unita_responsabile");
        $punti_contatto = dci_get_meta("punti_contatto");

    ?>
        <div class="container" id="main-container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <?php get_template_part("template-parts/common/breadcrumb"); ?>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="cmp-heading pb-3 pb-lg-4">
                        <div class="row">
                            <div class="col-lg-8">
                                <h1>
                                    <?php the_title(); ?>
                                </h1>
                                <h2 class="visually-hidden">Dettagli della procedura</h2>
                                <p class="subtitle-small mb-3">
                                    <?php echo $descrizione_breve ?>
                                </p>
                            </div>
                            <div class="col-lg-3 offset-lg-1 mt-5 mt-lg-0">
                                <?php
                                $hide_arguments = true;
                                get_template_part('template-parts/single/actions');
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php get_template_part('template-parts/single/image-large'); ?>


        <div class="container">
            <div class="row border-top row-column-border row-column-menu-left border-light">
                <div class="col-12 col-lg-3 mb-4 border-col">
                    <div class="cmp-navscroll sticky-top">
                        <nav class="navbar it-navscroll-wrapper navbar-expand-lg" aria-label="Indice della pagina" data-bs-navscroll>
                            <div class="navbar-custom" id="navbarNavProgress">
                                <div class="menu-wrapper">
                                    <div class="link-list-wrapper">
                                        <div class="accordion">
                                            <div class="accordion-item">
                                                <span class="accordion-header" id="accordion-title-one">
                                                    <button class="accordion-button pb-10 px-3 text-uppercase" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-one" aria-expanded="true" aria-controls="collapse-one">
                                                        Indice della pagina
                                                        <svg class="icon icon-xs right">
                                                            <use href="#it-expand"></use>
                                                        </svg>
                                                    </button>
                                                </span>
                                                <div class="progress">
                                                    <div class="progress-bar it-navscroll-progressbar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <div id="collapse-one" class="accordion-collapse collapse show" role="region" aria-labelledby="accordion-title-one">
                                                    <div class="accordion-body">
                                                        <ul class="link-list" data-element="page-index">
                                                            <?php if ($descrizione) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#description">
                                                                        <span>Panoramica</span>
                                                                    </a>
                                                                </li>
                                                            <?php } ?>
                                                            <?php if ($destinatari) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#who-needs">
                                                                        <span>A chi &egrave; rivolto</span>
                                                                    </a>
                                                                </li>
                                                            <?php } ?>
                                                            <?php if ($mostra_come_fare) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#needed">
                                                                        <span>Come fare</span>
                                                                    </a>
                                                                </li>
                                                            <?php } ?>
                                                            <?php if (!empty($servizi_inclusi)) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#included-services">
                                                                        <span>Servizi collegati</span>
                                                                    </a>
                                                                </li>
                                                            <?php } ?>
                                                            <?php if (!empty($documenti)) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#included-documents">
                                                                        <span>Documenti</span>
                                                                    </a>
                                                                </li>
                                                            <?php } ?>
                                                            <?php if (!empty($punti_contatto)) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#contact-points">
                                                                        <span>Punti di contatto</span>
                                                                    </a>
                                                                </li>
                                                            <?php } ?>
                                                            <?php if (!empty($unita_responsabile)) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#responsible-unit">
                                                                        <span>Unit&agrave; responsabile</span>
                                                                    </a>
                                                                </li>
                                                            <?php } ?>
                                                            <?php if ($more_info) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#more-info">
                                                                        <span>Ulteriori informazioni</span>
                                                                    </a>
                                                                </li>
                                                            <?php } ?>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
                <div class="col-12 col-lg-9">
                    <div class="it-page-sections-container">
                        <?php if (!empty($descrizione)) { ?>
                            <section class="it-page-section mb-30">
                                <h2 class="h3 mb-3" id="description">Panoramica</h2>
                                <div class="richtext-wrapper lora">
                                    <?php echo $descrizione ?>
                                </div>
                            </section>
                        <?php } ?>
                        <?php if (!empty($destinatari)) { ?>
                            <section class="it-page-section mb-30">
                                <h2 class="h3 mb-3" id="who-needs">A chi &egrave; rivolto</h2>
                                <div class="richtext-wrapper lora">
                                    <?php echo $destinatari ?>
                                </div>
                            </section>
                        <?php } ?>
                        <?php if ($mostra_come_fare) { ?>
                            <section class="it-page-section mb-30">
                                <h2 class="h3 mb-3" id="needed">Come fare</h2> 
                                <div class="richtext-wrapper lora"><?php 
                                    echo $come_fare_intro;
                                    if (!empty($come_fare_list)) { ?>
                                        <ul>
                                            <?php
                                            foreach ($come_fare_list as $come_fare_item) { ?>
                                                <li><span><?php echo $come_fare_item ?></span></li>
                                            <?php } ?>
                                        </ul> <?php
                                    } ?>
                                </div> <?php
        
                                foreach (array_values($fasi_gruppo) as $n_fase => $fase_riga) {
                                    $fase = get_post($fase_riga['fase_selezionata']);
                                    $descrizione_fase = dci_get_wysiwyg_field('desc_fase', '_dci_fase_', $fase->ID);
                                    $documenti_fase = dci_get_meta('documenti', '_dci_fase_', $fase->ID) ?: array();
                                    $contatti_fase = dci_get_meta('punti_contatto', '_dci_fase_', $fase->ID) ?: array();
                                    $uo_id = intval(dci_get_meta('unita_responsabile', '_dci_fase_', $fase->ID));
                                    $servizi_fase = array_filter(array_map('get_post', dci_get_meta('servizi_inclusi', '_dci_fase_', $fase->ID) ?: array()), fn($servizio) => $servizio && $servizio->post_status === 'publish');

                                    $scadenza = '';
                                    if (($fase_riga['type_date'] ?? '') === 'calendar') {
                                        if (!empty($fase_riga['scadenza_fase'])) {
                                            $scadenza = 'Scadenza fissata al: ' . $fase_riga['scadenza_fase'];
                                        }
                                    } elseif (!empty($fase_riga['count_giorni'])) {
                                        $giorni = intval($fase_riga['count_giorni']);
                                        $riferimenti = array('fase' => ' dopo la scadenza dell\'attività precedente', 'totale' => ' dall\'inizio della procedura');
                                        $scadenza = 'L\'attività scade ' . ($giorni === 1 ? '1 giorno' : $giorni . ' giorni') . ($riferimenti[$fase_riga['type_count_giorni'] ?? ''] ?? '') . '.';
                                    }
                                    ?>
                                    <div class="collapse-div mb-4">
                                        <a class="primary-bg collapse-header p-2 d-flex align-items-center" style="text-decoration: none" data-bs-toggle="collapse" href="#collapsefase<?= $n_fase ?>" role="button" aria-expanded="false" aria-controls="collapsefase<?= $n_fase ?>">

                                            <div class="h5 px-2 me-2 my-0">
                                                <span class="white-color"> <?= $n_fase + 1 ?> </span>
                                            </div>

                                            <div class="flex-grow-1 d-flex justify-content-between align-items-center p-0 my-0 ps-3 border-start">
                                                <h3 class="h5 white-color mb-0"> <?= dci_get_meta('titolo_fase', '_dci_fase_', $fase->ID) ?: $fase->post_title; ?> </h3>
                                                <svg class="icon icon-white ms-4 chevron"><use href="#it-expand"></use></svg>
                                            </div>

                                        </a>
                                        <div class="ps-4">
                                            <div class="collapse clearfix border-start" id="collapsefase<?= $n_fase ?>">
                                                <div class="collapse-body p-3 ms-3">
                                                    <?php if ($descrizione_fase) { ?>
                                                        <div class="richtext-wrapper lora"><?= $descrizione_fase ?></div>
                                                    <?php } ?>

                                                    <?php if ($servizi_fase) { ?>
                                                        <h4 class="h5 my-3">Servizi collegati</h4>
                                                        <div class="row g-4">
                                                            <?php foreach ($servizi_fase as $servizio) { ?>
                                                                <div class="col-lg-6 col-md-12">
                                                                    <?php
                                                                    $mostra_dettagli_servizi = true;
                                                                    get_template_part("template-parts/servizio/card"); ?>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>

                                                    <?php if ($documenti_fase) { ?>
                                                        <h4 class="h5 my-3">Documenti correlati</h4>
                                                        <div class="row">
                                                            <?php foreach ($documenti_fase as $documento_id) {
                                                                $documento = get_post($documento_id); ?>
                                                                <div class="col-12 col-md-6 mb-3 card-wrapper">
                                                                    <?php get_template_part("template-parts/documento/card"); ?>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>

                                                    <?php if ($contatti_fase) { ?>
                                                        <h4 class="h5 my-3">Contatti</h4>
                                                        <div class="row">
                                                            <?php foreach ($contatti_fase as $pc_id) { ?>
                                                                <div class="col-lg-6 col-md-12 mb-4">
                                                                    <?php get_template_part("template-parts/punto-contatto/card"); ?>
                                                                </div>
                                                            <?php } ?>
                                                        </div>
                                                    <?php } ?>

                                                    <?php if ($uo_id) { ?>
                                                        <h4 class="h5 my-3">Contatta l'ufficio</h4>
                                                        <div class="row">
                                                            <div class="col-12 col-md-8 col-lg-6 mb-0">
                                                                <?php
                                                                $with_border = true;
                                                                $no_vertical_margin = true;
                                                                get_template_part("template-parts/unita-organizzativa/card-full");
                                                                ?>
                                                            </div>
                                                        </div>
                                                    <?php } ?>

                                                    <?php if ($scadenza) { ?>
                                                        <h4 class="h5 mt-3">Tempistiche attività</h4>
                                                        <p class="info-text mb-0"><?= esc_html($scadenza) ?></p>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </section>
                        <?php } ?>         
                        <?php if (!empty($servizi_inclusi)) { ?>
                            <section class="it-page-section mb-30">
                                <h2 class="h3 mb-3" id="included-services">Servizi collegati</h2>
                                <div class="row g-4">
                                    <?php foreach ($servizi_inclusi as $servizio_Id) { 
                                        $servizio = get_post($servizio_Id); ?>
                                        <div class="col-lg-6 col-md-12"> <?php
                                                    $mostra_dettagli_servizi = true;
                                                    get_template_part("template-parts/servizio/card"); ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </section>
                        <?php } ?>

                        <?php if (!empty($documenti)) { ?>
                            <section class="it-page-section mb-30">
                                <h2 class="h3 mb-3" id="included-documents">Documenti</h2>
                                <div class="row g-4">
                                    <?php foreach ($documenti as $documento_Id) {
                                        $documento = get_post($documento_Id); ?>
                                        <div class="col-lg-6 col-md-12"> <?php
                                                    get_template_part("template-parts/documento/card"); ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </section>
                        <?php
                        } ?>

                        <?php if (!empty($punti_contatto)) { ?>
                            <section class="it-page-section mb-30">
                                <h2 class="h3 mb-3" id="contact-points">Punti di Contatto</h2>
                                <div class="row g-4">
                                    <?php foreach ($punti_contatto as $pc_id) { ?>
                                        <div class="col-lg-6 col-md-12"> <?php
                                            $with_border = true;
                                            $no_vertical_margin = true;
                                            get_template_part("template-parts/punto-contatto/card"); ?>
                                        </div>
                                    <?php } ?>
                                </div>
                            </section>
                        <?php
                        } ?>

                        <?php if (!empty($unita_responsabile)) { ?>
                            <section class="it-page-section mb-30">
                                <h2 class="h3 mb-3" id="responsible-unit">Unit&agrave; Responsabile </h2>
                                <div class="row g-4">
                                    <div class="col-lg-6 col-md-12"> <?php
                                        $uo_id = $unita_responsabile;
                                        $with_border = true;
                                        $no_vertical_margin = true;
                                        get_template_part("template-parts/unita-organizzativa/card-full"); ?>
                                    </div>
                                </div>
                            </section>
                        <?php
                        } ?>
                        <section class="it-page-section">
                            <?php if ($more_info) {  ?>
                                <section class="it-page-section mb-30">
                                    <h2 class="h3 mb-3" id="more-info">Ulteriori informazioni</h2>
                                    <div class="richtext-wrapper lora">
                                        <?php echo $more_info ?>
                                    </div>
                                </section>
                            <?php }  ?>
                            <?php if ($argomenti) {  ?>
                                <div class="row">
                                    <div class="col-12 mb-30">
                                        <span class="text-paragraph-small">Argomenti:</span>
                                        <ul class="d-flex flex-wrap gap-2 mt-10 mb-30">
                                            <?php foreach ($argomenti as $item) { ?>
                                                <li>
                                                    <a href="<?php echo get_term_link($item); ?>" class="chip chip-simple">
                                                        <span class="chip-label">
                                                            <?php echo $item->name; ?>
                                                        </span>
                                                    </a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                        <?php get_template_part('template-parts/single/page_bottom', "simple"); ?>
                                    </div>
                                </div>
                            <?php }  ?>
                        </section>
                    </div>
                </div>
            </div>
        </div>
        <?php get_template_part("template-parts/common/valuta-servizio"); ?>
        <?php get_template_part('template-parts/single/more-posts', 'carousel'); ?>
        <?php 
        $visualizza_contatto = dci_get_option('visualizzaContatto', 'footer');
        if($visualizza_contatto == 'visible')
            get_template_part("template-parts/common/assistenza-contatti"); 
        ?>

    <?php
    endwhile;
    ?>
</main>
<?php
get_footer();
