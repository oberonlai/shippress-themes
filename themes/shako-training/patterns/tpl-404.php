<?php
/**
 * Title: 404
 * Slug: shako-training/tpl-404
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Inserter: no
 * Description: Not-found statement and a way back.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-sec sh-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-sec sh-pagehead"><!-- wp:paragraph {"className":"sh-label sh-label--left"} -->
<p class="sh-label sh-label--left"><?php echo esc_html( shako_training_t( 'nf_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"sh-h1 sh-h1--page"} -->
<h1 class="wp-block-heading sh-h1 sh-h1--page"><?php echo esc_html( shako_training_t( 'nf_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-body"} -->
<p class="sh-body"><?php echo esc_html( shako_training_t( 'nf_text' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"sh-btns"} -->
<div class="wp-block-buttons sh-btns">
<!-- wp:button {"className":"sh-pill sh-pill--solid"} -->
<div class="wp-block-button sh-pill sh-pill--solid"><a class="wp-block-button__link wp-element-button" href="<?php echo shako_training_url( '/' ); ?>"><?php echo esc_html( shako_training_t( 'nf_home' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
