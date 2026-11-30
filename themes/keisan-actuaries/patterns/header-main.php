<?php
/**
 * Title: Header: top bar with anchor menu
 * Slug: keisan-actuaries/header-main
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, header
 * Viewport Width: 1440
 * Inserter: no
 * Description: Top bar with the wordmark, one anchor menu and the single request button.
 */
?>
<!-- wp:group {"align":"full","className":"kz-top","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kz-top"><!-- wp:group {"className":"kz-top__in","layout":{"type":"default"}} -->
<div class="wp-block-group kz-top__in"><!-- wp:html -->
<a class="kz-brand" href="<?php echo keisan_actuaries_url( '/' ); ?>"><svg class="kz-mark" viewBox="0 0 32 32" width="32" height="32" aria-hidden="true" focusable="false"><rect width="32" height="32" rx="7" fill="#62586A"/><path d="M8 8h16v3H8zM8 13h12v3H8zM8 18h8v3H8zM8 23h4v3H8z" fill="#fff"/></svg><span class="kz-brand__name"><?php echo esc_html( keisan_actuaries_t( 'wm_name' ) ); ?></span></a>
<!-- /wp:html -->

<!-- wp:navigation {"overlayMenu":"mobile","className":"kz-nav","layout":{"type":"flex","orientation":"horizontal"}} /-->

<!-- wp:buttons {"className":"kz-top__btn"} -->
<div class="wp-block-buttons kz-top__btn">
<!-- wp:button {"className":"kz-btn"} -->
<div class="wp-block-button kz-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo keisan_actuaries_url( '/request-a-brief/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'cta_top' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
