<?php
global $post, $hideType;
$indirizzo = dci_get_meta("indirizzo", '', $post->ID);
$childof  = dci_get_meta("childof", '', $post->ID);
$descrizione_breve = dci_get_meta("descrizione_breve", '', $post->ID);
$img = get_the_post_thumbnail_url() ?? '';

if($img){ ?>
    <div class="card card-teaser card-teaser-image card-flex no-after rounded shadow-sm border border-light mb-0">
        <div class="card-image-wrapper with-read-more">
            <div class="content aling-top">
				<?php if (!$hideType) { ?>
					<div class="card-header border-0 pb-1">
						<?php
						echo '<span class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase text-primary">';
						echo 'Luogo' ; 
						echo '</span>';?>
					</div>
				<?php } ?>
             	<div class="card-body px-3 pb-3 <?php echo !$hideType ? '' : 'pt-3' ; ?>">
                    <h4 class="card-title text-paragraph-medium u-grey-light">
                        <a class="text-decoration-none" href="<?= get_permalink($post) ?>" data-element="service-link"><?php echo $post->post_title; ?></a>
                    </h4>
	            <p class="text-paragraph-card u-grey-light m-0">
					<?php echo $descrizione_breve; ?>
				</p>
				<?php if($childof == "0") { ?>
					<small><?php echo $indirizzo; ?></small>
				<?php } ?>
                </div>
            </div>
			<?php
				if($img){
					?>
						<div class="card-image card-image-rounded pb-5 img-bg" style="background-image:url('<?php echo $img; ?>');">     
						</div>
					<?php
				} 
			?>
        </div>
    </div>

<?php }else{ ?>

    <div class="card card-teaser card-teaser-image card-flex no-after rounded shadow-sm border border-light mb-0 p-3">
        <div class="content aling-top">
				<?php if (!$hideType) { ?>
					<div class="card-header border-0 pb-1">
						<?php
						echo '<span class="text-decoration-none title-xsmall-bold mb-2 category text-uppercase text-primary">';
						echo 'Luogo' ; 
						echo '</span>';?>
					</div>
				<?php } ?>
             <div class="card-body px-3 pb-3 <?php echo !$hideType ? '' : 'pt-3' ; ?>">
                <h4 class="card-title text-paragraph-medium u-grey-light">
		            <a href="<?= get_permalink($post) ?>" class="text-decoration-none"><?= $post->post_title; ?></a>
	            </h4>
	            <p class="text-paragraph-card u-grey-light m-0">
					<?php echo $descrizione_breve; ?>
				</p>
				<?php if($childof == "0") { ?>
					<small><?php echo $indirizzo; ?></small>
				<?php } ?>
            </div>
        </div>
    </div>
<?php } ?>