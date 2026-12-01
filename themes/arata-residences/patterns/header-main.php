<?php
/**
 * Title: Header: announcement strip and white bar
 * Slug: arata-residences/header-main
 * Categories: arata-residences
 * Keywords: hotel, crew, extended stay, header
 * Viewport Width: 1440
 * Inserter: no
 * Description: A slim navy announcement strip above a white sticky bar with the wordmark, the one menu, an outline call button and an amber reserve button.
 */
?>
<!-- wp:group {"className":"ar-strip","layout":{"type":"default"}} -->
<div class="wp-block-group ar-strip"><!-- wp:paragraph {"className":"ar-strip__t"} -->
<p class="ar-strip__t"><?php echo esc_html( arata_residences_t( 'strip_text' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-bar","layout":{"type":"default"}} -->
<div class="wp-block-group ar-bar"><!-- wp:group {"className":"ar-bar__in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-bar__in"><!-- wp:html -->
<a class="ar-brand" href="<?php echo arata_residences_url( '/' ); ?>" aria-label="<?php echo arata_residences_a( 'home_label' ); ?>"><svg class="ar-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><rect x="1" y="3" width="22" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M6 17V9h4v8M14 17V7h4v10" fill="none" stroke="currentColor" stroke-width="2"/></svg><span class="ar-brand__name"><?php echo esc_html( arata_residences_t( 'wm_name' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"navy","overlayTextColor":"base","className":"ar-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:buttons {"className":"ar-bar__btns"} -->
<div class="wp-block-buttons ar-bar__btns"><!-- wp:button {"className":"ar-btn ar-btn--ghost"} -->
<div class="wp-block-button ar-btn ar-btn--ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( arata_residences_t( 'tel_href' ) ); ?>"><?php echo esc_html( arata_residences_t( 'cta_call' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="<?php echo arata_residences_url( '/crew-bookings/' ); ?>"><?php echo esc_html( arata_residences_t( 'cta_reserve' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
