<?php
/**
 * Title: Home: next-intake straw bar
 * Slug: shako-training/front-intake
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Description: Flat straw notice bar under the hero with the next three start dates; wipes open on entry.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-intake","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-intake"><!-- wp:group {"className":"sh-intake__wrap sp-reveal sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group sh-intake__wrap sp-reveal sp-reveal--wipe"><!-- wp:group {"className":"sh-intake__bar","layout":{"type":"default"}} -->
<div class="wp-block-group sh-intake__bar"><!-- wp:paragraph {"className":"sh-intake__label"} -->
<p class="sh-intake__label"><?php echo esc_html( shako_training_t( 'in_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-intake__dates"} -->
<p class="sh-intake__dates"><a href="<?php echo shako_training_url( '/schedule/' ); ?>"><?php echo esc_html( shako_training_t( 'in_d1' ) ); ?></a> · <a href="<?php echo shako_training_url( '/schedule/' ); ?>"><?php echo esc_html( shako_training_t( 'in_d2' ) ); ?></a> · <a href="<?php echo shako_training_url( '/schedule/' ); ?>"><?php echo esc_html( shako_training_t( 'in_d3' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-intake__left"} -->
<p class="sh-intake__left"><?php echo esc_html( shako_training_t( 'in_left' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
