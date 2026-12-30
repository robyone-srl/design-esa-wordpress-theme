<?php
global $sito_tematico_id;

$argomento = get_term($args['argomento_id'], 'argomenti');
['siti' => $siti_tematici_id, 'contenuti' => $links] = dci_get_card_argomento($argomento->term_id);

?>

<div class="card card-teaser no-after rounded shadow-sm border border-light">
    <div class="card-body pb-5">
        <!-- card head -->
        <!-- <div class="category-top">
            <svg class="icon">
            <use
                xlink:href="#<?php #echo $icon ? $icon : 'it-info-circle'; ?>"
            ></use>
            </svg>
        </div> -->
        <h3 class="card-title title-xlarge-card"><?php echo $argomento->name?></h3>
        <p class="card-text">
            <?php echo $argomento->description?>
        </p>

        <!-- siti tematici -->
        <?php if($siti_tematici_id) { 
                    ?>
                        <p class="card-text pb-3"><?php echo count($siti_tematici_id) > 1 ? "Visita i siti:" : "Visita il sito:"; ?></p>
                    <?php 
                    foreach($siti_tematici_id as $sito_tematico_id){
                                $custom_class = "no-after mt-0";
                                get_template_part("template-parts/sito-tematico/card");
                    }
             } ?>

        <!-- links -->
        <?php if($links) { ?>
        <div class="link-list-wrapper mt-4">
            <ul class="link-list">
                <?php foreach ($links as $link_id) { 
                    $link_obj = get_post($link_id);
                    if (!empty($link_obj) && isset($link_obj->ID)) { ?>
                    <li>
                        <a class="list-item icon-left mb-2" href="<?php echo get_permalink(intval($link_id)); ?>">
                            <?php echo $link_obj->post_title; ?>
                        </a>
                    </li>
                <?php } }?>
            </ul>
        </div>
        <?php } ?>
    </div>
    <a class="read-more pt-0" href="<?php echo get_term_link(intval($argomento->term_id),'argomenti'); ?>">
        <span class="list-item-title-icon-wrapper">
            <span class="text">Esplora argomento</span>
            <svg class="icon">
                <use xlink:href="#it-arrow-right"></use>
            </svg>
        </span>
    </a>
</div>
<?php
$sito_tematico_id = null;