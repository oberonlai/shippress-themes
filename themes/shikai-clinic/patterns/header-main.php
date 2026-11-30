<?php
/**
 * Title: Header: strip and hairline bar
 * Slug: shikai-clinic/header-main
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Inserter: no
 * Description: A thin green strip with the first-visit days, then a hairline bar with the menu on the left, the centred wordmark and two outline pills.
 */
?>
<!-- wp:group {"className":"sk-strip","layout":{"type":"default"}} -->
<div class="wp-block-group sk-strip"><!-- wp:paragraph {"className":"sk-strip__t"} -->
<p class="sk-strip__t"><?php echo esc_html( shikai_clinic_t( 'strip' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-bar","layout":{"type":"default"}} -->
<div class="wp-block-group sk-bar"><!-- wp:navigation {"overlayMenu":"mobile","className":"sk-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:html -->
<a class="sk-brand" href="<?php echo shikai_clinic_url( '/' ); ?>"><svg class="sk-mark" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="20.7" cy="7" r="2.5" fill="#E64600"/></svg><span class="sk-brand__txt"><span class="sk-brand__name"><?php echo esc_html( shikai_clinic_t( 'wm_name' ) ); ?></span><span class="sk-brand__sub"><?php echo esc_html( shikai_clinic_t( 'wm_sub' ) ); ?></span></span></a>
<!-- /wp:html --><!-- wp:html -->
<div class="sk-pills"><a class="sk-pill sk-pill--sm sk-pill--book" href="<?php echo shikai_clinic_url( '/book/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'pill_book' ) ); ?> <svg class="sk-arrow" viewBox="0 0 12 12" width="12" height="12" aria-hidden="true" focusable="false"><path d="M3 9 9 3M4 3h5v5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a><a class="sk-pill sk-pill--sm sk-pill--check" href="<?php echo shikai_clinic_url( '/symptoms/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'pill_check' ) ); ?> <svg class="sk-arrow" viewBox="0 0 12 12" width="12" height="12" aria-hidden="true" focusable="false"><path d="M3 9 9 3M4 3h5v5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
