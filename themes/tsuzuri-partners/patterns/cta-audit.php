<?php
/**
 * Title: Closing call to book a letter audit
 * Slug: tsuzuri-partners/cta-audit
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Closing line and the one repeated button, used at the end of inner pages.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tp-in tp-endcta","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tp-in tp-endcta"><!-- wp:group {"className":"tp-endcta__in","layout":{"type":"default"}} -->
<div class="wp-block-group tp-endcta__in"><!-- wp:heading {"level":2,"fontSize":"large","className":"tp-endcta__t"} -->
<h2 class="wp-block-heading tp-endcta__t has-large-font-size"><?php echo esc_html( tp_t( 'endcta_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tp-endcta__p"} -->
<p class="tp-endcta__p"><?php echo esc_html( tp_t( 'endcta_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"tp-btns","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-buttons tp-btns"><!-- wp:button {"className":"tp-btn"} -->
<div class="wp-block-button tp-btn"><a class="wp-block-button__link wp-element-button" href="/audit/"><?php echo esc_html( tp_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
