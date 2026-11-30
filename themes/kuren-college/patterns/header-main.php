<?php
/**
 * Title: Header: wordmark over the photo
 * Slug: kuren-college/header-main
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Inserter: no
 * Description: White wordmark with a sub-line on the left, the one menu on the right, phone and an outline Book a place button above it; sits over the hero photo.
 */
?>
<!-- wp:group {"className":"kc-header","layout":{"type":"default"}} -->
<div class="wp-block-group kc-header"><!-- wp:group {"className":"kc-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-header__in"><!-- wp:html -->
<a class="kc-brand" href="<?php echo kuren_college_url( '/' ); ?>" aria-label="<?php echo kuren_college_a( 'home_label' ); ?>"><svg class="kc-mark" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><rect x="1" y="1" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"/><path d="M1 21 21 1" fill="none" stroke="currentColor" stroke-width="2"/></svg><span class="kc-brand__name"><?php echo esc_html( kuren_college_t( 'wm_name' ) ); ?></span><span class="kc-brand__sub"><?php echo esc_html( kuren_college_t( 'wm_sub' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:group {"className":"kc-header__util","layout":{"type":"default"}} -->
<div class="wp-block-group kc-header__util"><!-- wp:paragraph {"className":"kc-phone"} -->
<p class="kc-phone"><a href="tel:0214803120"><?php echo esc_html( kuren_college_t( 'util_phone' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kc-header__btn"} -->
<div class="wp-block-buttons kc-header__btn"><!-- wp:button {"className":"kc-btn kc-btn--ghost"} -->
<div class="wp-block-button kc-btn kc-btn--ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo kuren_college_url( '/book/' ); ?>"><?php echo esc_html( kuren_college_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"primary-deep","overlayTextColor":"base","className":"kc-nav","layout":{"type":"flex","orientation":"horizontal"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
