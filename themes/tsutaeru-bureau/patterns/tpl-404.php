<?php
/**
 * Title: Template: not found
 * Slug: tsutaeru-bureau/tpl-404
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink opener and a white panel with a button back to the start.
 */
?>
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":1,"className":"tb-opener__t"} -->
<h1 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_404_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_notes_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel">
<!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_404_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--lg"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--lg"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_404_b' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
