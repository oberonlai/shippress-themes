<?php
/**
 * Title: Header: wordmark and split menu
 * Slug: tanmono-fabrics/header-main
 * Categories: tanmono-fabrics
 * Viewport Width: 1440
 * Description: A transparent header over the first photograph that becomes a fixed white bar once the photo has passed: wordmark at the left, one split menu, the cart at the right.
 */
?>
<!-- wp:group {"className":"tf-head","layout":{"type":"default"}} -->
<div class="wp-block-group tf-head"><!-- wp:html -->
<a class="tf-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'logo' ) ); ?></a>
<!-- /wp:html -->

<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"surface","overlayTextColor":"ink","className":"tf-nav","layout":{"type":"flex","justifyContent":"center"}} /-->

<!-- wp:html -->
<span class="tf-head__end" aria-hidden="true"></span>
<!-- /wp:html --></div>
<!-- /wp:group -->
