<?php
/**
 * Title: Header: translucent slab with anchor menu
 * Slug: fuda-signworks/header-main
 * Categories: fuda-signworks
 * Keywords: signage, header
 * Viewport Width: 1440
 * Inserter: no
 * Description: A pale translucent slab inset 10px from the top and sides with the wordmark, the one anchor menu and a single request pill.
 */
?>
<!-- wp:group {"className":"fs-slab","layout":{"type":"default"}} -->
<div class="wp-block-group fs-slab"><!-- wp:html -->
<a class="fs-brand" href="<?php echo fuda_signworks_url( '/' ); ?>" aria-label="<?php echo fuda_signworks_a( 'home_label' ); ?>"><?php echo esc_html( fuda_signworks_t( 'wm_name' ) ); ?></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"tint","overlayTextColor":"ink","className":"fs-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:buttons {"className":"fs-slab__btns"} -->
<div class="wp-block-buttons fs-slab__btns"><!-- wp:button {"className":"fs-btn fs-btn--sm"} -->
<div class="wp-block-button fs-btn fs-btn--sm"><a class="wp-block-button__link wp-element-button" href="<?php echo fuda_signworks_url( '/contact/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'cta_request_short' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
