<?php
/**
 * Notizia template file
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Design_Comuni_Italia
 */

global $uo_id, $inline;

get_header();
?>

    <main>
        <?php 
        while ( have_posts() ) :
            the_post();
            set_views($post->ID);
            $user_can_view_post = dci_members_can_user_view_post(get_current_user_id(), $post->ID);

            $prefix= '_dci_notizia_';
            $descrizione_breve = dci_get_meta("descrizione_breve", $prefix, $post->ID);
            $data_pubblicazione_arr = dci_get_data_pubblicazione_arr("data_pubblicazione", $prefix, $post->ID);
            $date = date_i18n('d F Y', mktime(0, 0, 0, $data_pubblicazione_arr[1], $data_pubblicazione_arr[0], $data_pubblicazione_arr[2]));
            $persone = dci_get_meta("persone", $prefix, $post->ID);
            $luoghi = dci_get_meta("luoghi", $prefix, $post->ID);
            $contenuto = dci_get_wysiwyg_field("testo_completo", $prefix, $post->ID);
            $documenti = dci_get_meta("documenti", $prefix, $post->ID);
            $allegati = dci_get_meta("allegati", $prefix, $post->ID);
            $datasets = dci_get_meta("dataset", $prefix, $post->ID);
            $a_cura_di = dci_get_meta("a_cura_di", $prefix, $post->ID);

            $gallery = dci_get_meta("gallery", $prefix, $post->ID);
            $video = dci_get_meta("video", $prefix, $post->ID);
            $trascrizione = dci_get_meta("trascrizione", $prefix, $post->ID);

            $punti_contatto = dci_get_meta("contatti", $prefix, $post->ID);

            ?>
            <div class="container" id="main-container">
                <div class="row">
                    <div class="col px-lg-4">
                        <?php get_template_part("template-parts/common/breadcrumb"); ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8 px-lg-4 py-lg-2">
                        <h1 data-audio><?php the_title(); ?></h1>
                        <h2 class="visually-hidden" data-audio>Dettagli della notizia</h2>
                        <p data-audio>
                            <?php echo $descrizione_breve; ?>
                        </p>
                        <div class="row mt-5 mb-4">
                            <div class="col-6">
                                <small>Data:</small>
                                <p class="fw-semibold font-monospace">
                                    <?php echo $date; ?>
                                </p>
                            </div>
                            <div class="col-6">
                                <small>Tempo di lettura:</small>
                                <p class="fw-semibold" id="readingTime"></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 offset-lg-1">
                        <?php
                        $inline = true;
                        get_template_part('template-parts/single/actions');
                        ?>
                    </div>
                </div>
            </div>
            <?php get_template_part('template-parts/single/image-large'); ?>
            <div class="container">
                <div class="row border-top border-light row-column-border row-column-menu-left">
                    <aside class="col-lg-3">
                        <div class="cmp-navscroll sticky-top">
                            <nav class="navbar it-navscroll-wrapper navbar-expand-lg" aria-label="Indice della pagina" data-bs-navscroll>
                                <div class="navbar-custom" id="navbarNavProgress">
                                    <div class="menu-wrapper">
                                        <div class="link-list-wrapper">
                                            <div class="accordion">
                                                <div class="accordion-item">
                                                    <span class="accordion-header" id="accordion-title-one">
                                                        <button
                                                            class="accordion-button pb-10 px-3 text-uppercase"
                                                            type="button"
                                                            aria-controls="collapse-one"
                                                            aria-expanded="true"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#collapse-one"
                                                        >INDICE DELLA PAGINA
                                                            <svg class="icon icon-sm icon-primary align-top">
                                                                <use xlink:href="#it-expand"></use>
                                                            </svg>
                                                        </button>
                                                    </span>
                                                    <div class="progress">
                                                        <div class="progress-bar it-navscroll-progressbar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <div id="collapse-one" class="accordion-collapse collapse show" role="region" aria-labelledby="accordion-title-one">
                                                        <div class="accordion-body">
                                                            <ul class="link-list" data-element="page-index">
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#contenuto-principale">
                                                                    <span>Contenuto</span>
                                                                    </a>
                                                                </li>
                                                                <?php if( is_array($documenti) && count($documenti) ) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#documenti">
                                                                    <span>Documenti</span>
                                                                    </a>
                                                                </li>
                                                                <?php } ?>
                                                                <?php if( is_array($allegati) && count($allegati) ) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#allegati">
                                                                    <span>Allegati</span>
                                                                    </a>
                                                                </li>
                                                                <?php } ?>
                                                                <?php if( is_array($datasets) && count($datasets) ) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#dataset">
                                                                    <span>Dataset</span>
                                                                    </a>
                                                                </li>
                                                                <?php } ?>
                                                                
                                                                <?php if( is_array($persone) && count($persone) ) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#persone">
                                                                    <span>Persone</span>
                                                                    </a>
                                                                </li>
                                                                <?php } ?>
                                                                
                                                                <?php if( is_array($luoghi) && count($luoghi) ) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#luoghi">
                                                                    <span>Luoghi</span>
                                                                    </a>
                                                                </li>
                                                                <?php } ?>
                                                                <?php if ($a_cura_di) { ?>
                                                                <li class="nav-item">
                                                                    <a class="nav-link" href="#a-cura-di">
                                                                    <span>A cura di</span>
                                                                    </a>
                                                                </li>
                                                                <?php } ?>

                                                                <?php if ($punti_contatto && is_array($punti_contatto) && count($punti_contatto) > 0) { ?>
                                                                    <li class="nav-item">
                                                                        <a class="nav-link" href="#altri_contatti">
                                                                            <span>Altri contatti</span>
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
                    </aside>
                    <section class="col-lg-9 it-page-sections-container border-light" id="content">
                    <article class="it-page-section anchor-offset" data-audio>
                        <h2 id="contenuto-principale" class="h3">Contenuto</h2>
                        <div class="richtext-wrapper lora">
                            <?php echo $contenuto; ?>
                        </div>
                        <?php if (is_array($gallery) && count($gallery)) {
                            get_template_part("template-parts/single/gallery");
                        } ?>
                        <?php if ($video) {
                            get_template_part("template-parts/single/video");
                        } ?>
                    </article>
                    <?php if( is_array($documenti) && count($documenti) ) { ?>
                    <article class="it-page-section anchor-offset mt-5">
                        <h2 id="documenti" class="h3">Documenti</h2>
                        <div class="card-wrapper card-teaser-wrapper card-teaser-wrapper-equal">
                            <?php foreach ($documenti as $doc_id) {
                                $documento = get_post($doc_id);
                            ?>
                            <div class="card card-teaser shadow-sm p-4 mt-3 rounded border border-light flex-nowrap">
                                <svg class="icon" aria-hidden="true">
                                <use
                                    xlink:href="#it-clip"
                                ></use>
                                </svg>
                                <div class="card-body">
                                <h3 class="card-title">
                                    <a class="text-decoration-none" href="<?php echo get_permalink($doc_id); ?>" aria-label="Visualizza il documento <?php echo $documento->post_title; ?>" title="Visualizza il documento <?php echo $documento->post_title; ?>">
                                        <?php echo $documento->post_title; ?>
                                    </a>
                                </h3>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </article>
                    <?php } ?>
                    <?php if( is_array($allegati) && count($allegati) ) { ?>
                    <article class="it-page-section anchor-offset mt-5">
                        <h2 id="allegati" class="h3">Allegati</h2>
                        <div class="card-wrapper card-teaser-wrapper card-teaser-wrapper-equal">
                            <?php foreach ($allegati as $all_url) {
                                $all_id = attachment_url_to_postid($all_url);
                                $allegato = get_post($all_id);
                            ?>
                            <div class="card card-teaser shadow-sm p-4 mt-3 rounded border border-light flex-nowrap">
                                <svg class="icon" aria-hidden="true">
                                <use
                                    xlink:href="#it-clip"
                                ></use>
                                </svg>
                                <div class="card-body">
                                <h3 class="card-title">
                                    <a class="text-decoration-none" href="<?php echo $all_url; ?>" aria-label="Scarica l'allegato <?php echo $allegato->post_title; ?>" title="Scarica l'allegato <?php echo $allegato->post_title; ?>">
                                        <?php echo $allegato->post_title; ?>
                                    </a>
                                </h3>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </article>
                    <?php } ?>
                        <?php if( is_array($datasets) && count($datasets) ) { ?>
                        <article class="it-page-section anchor-offset mt-5">
                            <h2 id="dataset" class="h3">Dataset</h2>
                            <div class="card-wrapper card-teaser-wrapper card-teaser-wrapper-equal">
                                <?php foreach ($datasets as $dataset_id) {
                                    $dataset = get_post($dataset_id);
                                    ?>
                                    <div class="card card-teaser shadow-sm p-4 mt-3 rounded border border-light flex-nowrap">
                                        <svg class="icon" aria-hidden="true">
                                            <use
                                                    xlink:href="#it-clip"
                                            ></use>
                                        </svg>
                                        <div class="card-body">
                                            <h3 class="card-title">
                                                <a class="text-decoration-none" href="<?php echo get_permalink($dataset_id); ?>" aria-label="Visualizza il dataset <?php echo $dataset->post_title; ?>" title="Visualizza il dataset <?php echo $dataset->post_title; ?>">
                                                    <?php echo $dataset->post_title; ?>
                                                </a>
                                            </h3>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </article>
                        <?php } ?>

                        <?php if(is_array($persone) && count($persone)) { ?>
                        <article class="it-page-section anchor-offset mt-5">
                            <h2 id="persone" class="h3">Persone</h2>
                            <div class="row g-2">
                            <?php 
                                foreach ($persone as $pp_id) {
                                    if (FALSE !== get_post_status( $pp_id )) {
                                        $with_border = true;
                                        $hide_incarichi = true;
                                    ?>
                                        <div class="col-lg-6 col-md-12 d-flex">
                                            <?php 
                                            $title_level = 3;
                                            get_template_part("template-parts/persona_pubblica/card"); ?>
                                        </div> <?php 
                                    } 
                                } ?>
                                </div>
                        </article>
                        <?php }?>

                        <?php if(is_array($luoghi) && count($luoghi)) { ?>
                        <article class="it-page-section anchor-offset mt-5">
                            <h2 id="luoghi" class="h3">Luoghi</h2>
                            <div class="row g-2"> <?php 
                                foreach ($luoghi as $luogo_id) { ?>
                                    <div class="col-xl-6 col-lg-7 col-md-12 d-flex"> <?php
                                        $luogo = get_post($luogo_id);
                                        $show_contatti = true;
                                        get_template_part("template-parts/luogo/card-title"); ?>
                                    </div> <?php
                                } ?>
                            </div>
                        </article>
                        <?php }?>

                    <?php if ($a_cura_di) { ?>
                    <article class="it-page-section anchor-offset mt-5">
                        <h2 id="a-cura-di" class="h3">A cura di</h2>
                        <div class="row">
							<div class="col-12 col-sm-8">
								<?php foreach ($a_cura_di as $uo_id) {
                                    $with_border = true;
                                    $no_vertical_margin = true;
                                    $title_level = 3;
                                    get_template_part("template-parts/unita-organizzativa/card-full");
								} ?>
							</div>							
						</div>
                    </article>
                    <?php } ?>

                    <?php if ($punti_contatto && is_array($punti_contatto) && count($punti_contatto) > 0) { ?>
                            
                        <article class="it-page-section anchor-offset mt-5">
                            <h2 id="altri_contatti"  class="h3">Altri contatti</h2>
                            <div class="row">
                                <div class="row">  <?php 
                                    foreach ($punti_contatto as $pc_id) { 
                                        $contatto = get_post($pc_id);
                                        if(isset($contatto)){?>
                                            <div class="col-md-6 col-sm-12 mb-3 card-wrapper">
                                                <?php
                                                $with_border = true;
										        $title_level = 3;
                                                get_template_part("template-parts/punto-contatto/card"); ?>
                                            </div>  <?php  
                                        }
                                    } ?>
                                </div>					
                            </div>
                        </article>
                    <?php } ?>

                    <h2 class="visually-hidden">Ulteriori informazioni</h2>
                    <?php get_template_part('template-parts/single/page_bottom'); ?>
                    </section>
                </div>
            </div>
            <?php get_template_part("template-parts/common/valuta-servizio"); ?>
            <?php 
                $visualizza_contatto = dci_get_option('visualizzaContatto', 'footer');
                if($visualizza_contatto == 'visible')
                    get_template_part("template-parts/common/assistenza-contatti"); 
            ?>

        <?php
        endwhile; // End of the loop.
        ?>
    </main>
    <script>
        const descText = document.querySelector('#content').innerText;
        const wordsNumber = descText.split(' ').length
        document.querySelector('#readingTime').innerHTML = `${Math.ceil(wordsNumber / 200)} min`;
    </script>
<?php
get_footer();

