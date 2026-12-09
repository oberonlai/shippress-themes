<?php
/**
 * Title: Header: wordmark, centred menu, commission button
 * Slug: zusetsu-studio/header-main
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Sticky 88px white bar: signal-square wordmark at the left, five links centred, one cobalt button at the right; 46px square menu button below 1024px.
 */
?>
<!-- wp:group {"align":"full","className":"zs-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zs-header"><!-- wp:group {"className":"zs-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-header__in"><!-- wp:group {"className":"zs-brand","layout":{"type":"default"}} -->
<div class="wp-block-group zs-brand"><!-- wp:site-title {"level":0,"className":"zs-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"mobile","className":"zs-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--><!-- wp:buttons {"className":"zs-btns zs-header__cta"} -->
<div class="wp-block-buttons zs-btns zs-header__cta"><!-- wp:button {"className":"zs-btn zs-btn--cobalt zs-btn--head"} -->
<div class="wp-block-button zs-btn zs-btn--cobalt zs-btn--head"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( zusetsu_studio_t( 'cta_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
