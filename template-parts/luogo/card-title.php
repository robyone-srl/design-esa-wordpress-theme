<?php
global $luogo, $show_descrizione, $show_contatti, $title_level;
$livello_titolo = $title_level ?: 4;

$prefix = '_dci_luogo_';

$card_title = $luogo->post_title;
$titleparent = null;
$descrizione_breve = dci_get_meta("descrizione_breve", $prefix, $luogo->ID);

$childof = dci_get_meta("childof", $prefix, $luogo->ID);

$immagine = get_the_post_thumbnail_url($luogo->ID);

if(!empty($childof)) {
    $childofwhile = $childof;
    $luoghi_visitati = [];
    while(!empty($childofwhile) && !in_array($childofwhile, $luoghi_visitati)) {
        $luoghi_visitati[] = $childofwhile;
		$titleparent = get_the_title( $childof );
		$indirizzo = dci_get_meta("indirizzo", $prefix, $childofwhile);
        $childofwhile = dci_get_meta("childof", $prefix, $childofwhile);
    }  
} else {
    $indirizzo = dci_get_meta("indirizzo", $prefix, $luogo->ID);
}

if($show_descrizione == '' || $show_descrizione == null) $show_descrizione = false;
if($show_contatti == '' || $show_contatti == null) $show_contatti = false;

if($show_contatti) {
        $punti_contatto = dci_get_meta("punti_contatto", $prefix, $luogo->ID);
        $prefix = '_dci_punto_contatto_';
        $contatti = array();
        foreach ($punti_contatto ?: [] as $pc_id) {
            $contatto = dci_get_full_punto_contatto($pc_id);
            $contatto["post_title"] = get_post($pc_id)->post_title;
            array_push($contatti, $contatto);
        }
        $other_contacts = array(
            'linkedin',
            'skype',
            'telegram',
            'twitter',
            'whatsapp'
        );
}
?>

<div class="card card-teaser rounded border border-light shadow-sm mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-auto mt-1">
                <?php
                    if($immagine) {
                        $refpost = $luogo;
					    get_template_part('template-parts/single/image-avatar');
                    } else {
                        ?>
                            <svg class="icon">
                                <use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#it-map-marker"></use>
                            </svg>
                        <?php
                    }
				?>
            </div>
            <div class="col">
                <div class="card-title">
                    <a href="<?php echo get_permalink($luogo); ?>">
                        <strong>
                            <?php echo $card_title; ?>
                        </strong>
                    </a>
                </div>
                <div class="card-text">
                    <small> <?php
                        if($show_descrizione){
                            echo $descrizione_breve;
                        } else {
							if($titleparent != null && $titleparent != "") echo "<strong>". $titleparent . "</strong><br />";
                            echo $indirizzo;
                        } ?>
                    </small>

                    <div class="card-text">
                        <?php 
                            if($show_contatti)
                            foreach ($contatti as $full_contatto) { ?>
                            <div class="card-text my-3">
                                <?php if (is_countable($punti_contatto) && count($punti_contatto) > 1) : ?>
                                    <h<?php echo $livello_titolo; ?> class="h6">
                                        <?php echo $full_contatto["post_title"] ?>
                                    </h<?php echo $livello_titolo; ?>>
                                <?php endif; ?>
                                <?php if (array_key_exists('indirizzo', $full_contatto) && is_array($full_contatto['indirizzo']) && count($full_contatto['indirizzo'])) {
                                    echo '<div class="mb-3">';
                                    foreach ($full_contatto['indirizzo'] as $dati) {
                                        echo '<p>' . $dati['valore'];
                                        if ($dati['dettagli']) {
                                            echo $dati['dettagli'];
                                        }
                                        echo '</p>';
                                    }
                                    echo '</div>';
                                } ?>
                                <?php if (array_key_exists('telefono', $full_contatto) && is_array($full_contatto['telefono']) && count($full_contatto['telefono'])) {
                                    foreach ($full_contatto['telefono'] as $dati) {
                                ?>
                                        <p>
                                            Telefono:
                                            <a target="_blank" aria-label="contatta telefonicamente tramite il numero <?php echo $dati['valore']; ?>" title="chiama <?php echo $dati['valore']; ?>" href="tel:<?php echo normalize_tel_for_href($dati['valore']); ?>">
                                                <?php echo $dati['valore']; ?>
                                            </a>
                                            <?php echo $dati['dettagli']; ?>
                                        </p>
                                <?php
                                    }
                                } ?>
                                <?php if (array_key_exists('url', $full_contatto) && is_array($full_contatto['url']) && count($full_contatto['url'])) {
                                    foreach ($full_contatto['url'] as $dati) { ?>
                                        <p>
                                            Collegamento web:
                                            <a target="_blank" aria-label="scopri di più su <?php echo $dati['valore']; ?> - link esterno - apertura nuova scheda" title="vai sul sito <?php echo $dati['valore']; ?>" href="<?php echo $dati['valore']; ?>">
                                                <?php echo $dati['valore']; ?>
                                            </a>
                                            <?php echo $dati['dettagli']; ?>
                                        </p>
                                <?php }
                                } ?>
                                <?php if (array_key_exists('email', $full_contatto) && is_array($full_contatto['email']) && count($full_contatto['email'])) {
                                    foreach ($full_contatto['email'] as $dati) { ?>
                                        <p>
                                            Email:
                                            <a target="_blank" aria-label="invia un'email a <?php echo $dati['valore']; ?>" title="invia un'email a <?php echo $dati['valore']; ?>" href="mailto:<?php echo $dati['valore']; ?>">
                                                <?php echo $dati['valore']; ?>
                                            </a>
                                            <?php echo $dati['dettagli']; ?>
                                        </p>
                                <?php }
                                } ?>
                                <?php if (array_key_exists('pec', $full_contatto) && is_array($full_contatto['pec']) && count($full_contatto['pec'])) {
                                    foreach ($full_contatto['pec'] as $dati) { ?>
                                        <p>
                                            Posta elettronica certificata (PEC):
                                            <a aria-label="invia un'email PEC a <?php echo $dati['valore']; ?>" title="invia un'email PEC a <?php echo $dati['valore']; ?>" href="mailto:<?php echo $dati['valore']; ?>">
                                                <?php echo $dati['valore']; ?>
                                            </a>
                                            <?php echo $dati['dettagli']; ?>
                                        </p>
                                <?php }
                                } ?>
                                <?php foreach ($other_contacts as $type) {
                                    if (array_key_exists($type, $full_contatto) &&  is_array($full_contatto[$type]) && count($full_contatto[$type])) {
                                        foreach ($full_contatto[$type] as $dati) {                        echo '<p>';
                                            if($icon = SOCIAL_ICONS[$type] ?? false)
                                            { ?>
                                                <svg class="icon icon-secondary icon-sm" aria-hidden="true">
                                                    <use xlink:href="#<?= $icon ?>"></use>
                                                </svg>
                                                <span class="visually-hidden"><?= $type ?></span>
                                            <?php }
                                            else
                                                echo $type.': ';
                    
                                            echo $dati['valore'].(trim($dati['dettagli']) ? '('.$dati['dettagli'].')' : '') .'</p>';
                                        }
                                    }
                                } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

