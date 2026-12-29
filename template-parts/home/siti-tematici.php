<?php
global $sito_tematico_id, $count, $container_css_class;

$siti_tematici = $args['siti_tematici'] ?? [];
if (is_array($siti_tematici) && count($siti_tematici)) {
?>
<section id="siti-tematici<?= $args['suffisso_id'] ?? '' ?>" class="<?php echo $container_css_class; ?>">
  <div class="container my-5">
    <div class="row">
      <h2 class="mb-0"><?= esc_html(($args['titolo'] ?? '') ?: "Siti tematici") ?></h2>
    </div>
    <div class="pt-4 pt-lg-30">
      <div class="row gy-4">
        <?php
        $count = 0;
        foreach ($siti_tematici as $sito_tematico_id) {
        ?>
          <div class="col-12 col-md-6 col-lg-4 card-wrapper pb-0">
            <?php
            get_template_part("template-parts/sito-tematico/card");
            ?>
          </div>
        <?php
        ++$count;
        }
        ?>
      </div>
    </div>
  </div>
</section>
<?php } ?>