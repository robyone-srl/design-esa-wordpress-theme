<?php
$procedure_ids = get_posts(array('post_type' => 'procedura', 'posts_per_page' => -1, 'fields' => 'ids'));
$argomenti = $procedure_ids ? get_terms(array('taxonomy' => 'argomenti', 'object_ids' => $procedure_ids)) : array();
$post_terms = array_map('absint', (array) ($_GET['post_terms'] ?? array()));
?>
<button class="btn btn-outline-primary btn-xs w-100 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#filtro-argomenti" aria-expanded="false" aria-controls="filtro-argomenti">
    Filtra per argomenti
    <svg class="icon icon-primary icon-xs ms-2" aria-hidden="true">
        <use href="#it-expand"></use>
    </svg>
</button>
<div class="collapse d-lg-block" id="filtro-argomenti">
    <fieldset>
        <legend class="h6 px-2 pt-4 mb-0 text-uppercase category-list__title">Filtra per argomenti</legend>
        <?php if ($argomenti) { ?>
            <div class="categoy-list pb-4">
                <ul>
                    <?php foreach ($argomenti as $argomento) { ?>
                        <li>
                            <div class="form-check">
                                <div class="checkbox-body border-light py-1">
                                    <input
                                        type="checkbox"
                                        id="argomento-<?php echo $argomento->term_id; ?>"
                                        name="post_terms[]"
                                        value="<?php echo $argomento->term_id; ?>"
                                        <?php checked(in_array($argomento->term_id, $post_terms)); ?>
                                        onChange="this.form.submit()"
                                    />
                                    <label for="argomento-<?php echo $argomento->term_id; ?>" class="subtitle-small_semi-bold mb-0 category-list__list">
                                        <?php echo $argomento->name; ?>
                                    </label>
                                </div>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        <?php } else { ?>
            <p class="text-paragraph-regular-medium ps-2 mb-0">Nessun filtro disponibile</p>
        <?php } ?>
    </fieldset>
</div>
