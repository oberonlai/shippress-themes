<?php
/**
 * Title: Header: night bar, centred wordmark
 * Slug: kukan-studio/header-main
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Night 80px bar: anchors left and right of a centred wordmark, one outline booking button; overlay menu on small screens.
 */
?>
<!-- wp:group {"align":"full","className":"kk-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-header"><!-- wp:group {"className":"kk-in kk-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-header__in"><!-- wp:group {"className":"kk-brand","layout":{"type":"default"}} -->
<div class="wp-block-group kk-brand"><!-- wp:site-title {"level":0,"className":"kk-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"mobile","className":"kk-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-btn kk-btn--outline kk-header__cta"} -->
<div class="wp-block-button kk-btn kk-btn--outline kk-header__cta"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( kukan_studio_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
