<?php
/**
 * Title: Home: one brief band
 * Slug: tsutaeru-bureau/front-brief
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Full-bleed ink band: the stacked question ONE BRIEF IS ENOUGH. on the left, a paragraph, the red Send a brief button and the reply promise on the right.
 */
?>
<!-- wp:group {"className":"tb-cta","tagName":"section","align":"full","anchor":"brief","layout":{"type":"default"}} -->
<section id="brief" class="wp-block-group alignfull tb-cta">
<!-- wp:group {"className":"tb-cta__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__in tb-in">
<!-- wp:group {"className":"tb-cta__l","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__l">
<!-- wp:heading {"level":2,"className":"tb-h1 tb-h1--cta"} -->
<h2 class="wp-block-heading tb-h1 tb-h1--cta"><?php echo esc_html( tsutaeru_bureau_t( 'cb_l1' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'cb_l2' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'cb_l3' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule"/>
<!-- /wp:separator --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-cta__r","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__r">
<!-- wp:paragraph {"className":"tb-cta__p"} -->
<p class="tb-cta__p"><?php echo esc_html( tsutaeru_bureau_t( 'cb_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--lg"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--lg"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"tb-cta__small"} -->
<p class="tb-cta__small"><?php echo esc_html( tsutaeru_bureau_t( 'cb_small' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
