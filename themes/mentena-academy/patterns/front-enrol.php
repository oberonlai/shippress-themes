<?php
/**
 * Title: Home: enrol band
 * Slug: mentena-academy/front-enrol
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-width slate band: one light line in white and the single green Enrol pill.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--enrol","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--enrol"><!-- wp:group {"className":"ma-in","layout":{"type":"default"}} -->
<div class="wp-block-group ma-in"><!-- wp:group {"className":"ma-enrol","layout":{"type":"default"}} -->
<div class="wp-block-group ma-enrol"><!-- wp:paragraph {"className":"ma-enrol__t"} -->
<p class="ma-enrol__t"><?php echo esc_html( mentena_academy_t( 'enrol_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ma-btns"} -->
<div class="wp-block-buttons ma-btns"><!-- wp:button {"className":"ma-pill ma-pill--green ma-pill--lg"} -->
<div class="wp-block-button ma-pill ma-pill--green ma-pill--lg"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( mentena_academy_t( 'enrol_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
