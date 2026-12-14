<?php
/**
 * Title: Header: wordmark, anchor menu, outline pill
 * Slug: shitagaki-desk/header-main
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Top bar: letter-spaced wordmark, one anchor menu, an outline pill "Send a draft".
 */
?>
<!-- wp:group {"align":"full","className":"sd-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sd-header"><!-- wp:group {"className":"sd-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-header__in"><!-- wp:group {"className":"sd-brand","layout":{"type":"default"}} -->
<div class="wp-block-group sd-brand"><!-- wp:site-title {"level":0,"className":"sd-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"mobile","className":"sd-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--><!-- wp:buttons {"className":"sd-btns"} -->
<div class="wp-block-buttons sd-btns"><!-- wp:button {"className":"sd-pill sd-pill--head"} -->
<div class="wp-block-button sd-pill sd-pill--head"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( shitagaki_desk_t( 'cta_pill' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
