<?php

/**
 * The template for displaying home
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Design_Comuni_Italia
 */

$home_sezioni = dci_get_home_sezioni();
$contatti_p_cont = dci_get_option("contattaci_contenuto", 'footer');


function get_section($name, $args = []) 
{
    $visualizza_contatto = dci_get_option('visualizzaContatto', 'footer');

    global $sfondo_grigio, $messages;
    switch ($name) {
        case 'hero':
            get_template_part("template-parts/home/hero", null, $args);
            break;
        case 'hero-chi-siamo':
            get_template_part("template-parts/home/hero-chi-siamo", null, $args);
            break;
        case 'notizie':
            get_template_part("template-parts/home/notizie", $args['visualizzazione_notizie'] ?? '', $args);
            break;
        case 'contenuti-evidenza':
            get_template_part("template-parts/home/contenuti-evidenza", null, $args);
            break;
        case 'luoghi-evidenza':
            get_template_part("template-parts/vivere-ente/luoghi");
            break;
        case 'servizi-evidenza':
            get_template_part("template-parts/servizio/servizi-in-evidenza");
            break;
        case 'calendario':
            get_template_part("template-parts/home/calendario", $args['visualizzazione_eventi'] ?? '', $args);
            break;
        case 'argomenti':
            get_template_part("template-parts/home/argomenti", null, $args);
            break;
        case 'siti-tematici': 
            $container_css_class = "my-5";
            get_template_part("template-parts/home/siti-tematici", null, $args);
            break;
        case 'domande-frequenti': 
            $container_css_class = "my-5";
            get_template_part("template-parts/home/domande-frequenti", null, $args);
            break;
        case 'galleria-foto': 
            $sfondo_grigio = false;
            get_template_part("template-parts/vivere-ente/galleria-foto");
            break;
        case 'ricerca':
            get_template_part("template-parts/home/ricerca");
            break;
        case 'valuta-servizio':
            get_template_part("template-parts/common/valuta-servizio");
            break;
        case 'assistenza-contatti':
            if($visualizza_contatto == 'visible' || $visualizza_contatto == null)
                get_template_part("template-parts/common/assistenza-contatti", null, $args);
            break; 
        default:
            break;
    }
}

get_header();
?>
<main id="main-container" class="main-container redbrown">
    <h1 class="visually-hidden">
        <?php echo dci_get_option("nome_comune"); ?>
    </h1>

    <?php
    $mostrate = [];
    foreach($home_sezioni as $sezione){
        $nome = $sezione['sezione'];
        $mostrate[$nome] = ($mostrate[$nome] ?? 0) + 1;

        // Si ripetono solo le sezioni con dati propri nella riga: le altre hanno un'unica configurazione
        if ($mostrate[$nome] > 1 && !in_array($nome, ['hero', 'hero-chi-siamo', 'notizie', 'contenuti-evidenza', 'calendario', 'argomenti', 'siti-tematici', 'domande-frequenti'], true)) continue;

        $sezione['suffisso_id'] = $mostrate[$nome] > 1 ? '-' . $mostrate[$nome] : '';
        get_section($nome, $sezione);
    } ?>
</main>
<?php
get_footer();