<?php
/**
 * Title: Front: hero and booking bar
 * Slug: akinai-cohort/front-hero
 * Categories: akinai-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Split hero (text left, photo flush right at 50%) with chips, CTA, two laurel badges and the booking bar.
 */
?>
<!-- wp:group {"className":"ak-hero","layout":{"type":"default"},"tagName":"section","align":"full","anchor":"top"} -->
<section id="top" class="wp-block-group alignfull ak-hero"><!-- wp:group {"className":"ak-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ak-hero__grid"><!-- wp:group {"className":"ak-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group ak-hero__text"><!-- wp:heading {"level":1,"className":"ak-h1"} -->
<h1 class="wp-block-heading ak-h1"><?php echo wp_kses_post( akinai_cohort_t( 'kba07f0ae' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ak-lead"} -->
<p class="ak-lead"><?php echo wp_kses_post( akinai_cohort_t( 'k22a32109' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ak-chips","layout":{"type":"default"}} -->
<div class="wp-block-group ak-chips"><!-- wp:paragraph {"className":"ak-chip"} -->
<p class="ak-chip"><?php echo wp_kses_post( akinai_cohort_t( 'kcfaf9369' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-chip"} -->
<p class="ak-chip"><?php echo wp_kses_post( akinai_cohort_t( 'kfac5dff4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-chip"} -->
<p class="ak-chip"><?php echo wp_kses_post( akinai_cohort_t( 'kd65adc11' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-chip"} -->
<p class="ak-chip"><?php echo wp_kses_post( akinai_cohort_t( 'k03a3189b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-chip"} -->
<p class="ak-chip"><?php echo wp_kses_post( akinai_cohort_t( 'k76de2fa2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-chip"} -->
<p class="ak-chip"><?php echo wp_kses_post( akinai_cohort_t( 'k0d9175fe' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"ak-cta ak-cta--hero"} -->
<div class="wp-block-buttons ak-cta ak-cta--hero"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#reserve"><?php echo wp_kses_post( akinai_cohort_t( 'kf3f44e65' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:group {"className":"ak-badges","layout":{"type":"default"}} -->
<div class="wp-block-group ak-badges"><!-- wp:group {"className":"ak-badge","layout":{"type":"default"}} -->
<div class="wp-block-group ak-badge"><!-- wp:html -->
<svg class="ak-laurel" viewBox="0 0 24 64" width="24" height="64" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M20 62C8 52 3 38 6 22"/><path d="M6 22c-3-4-3-8-1-12M6 22c5-1 8-4 9-8M8 36c-4-1-7-4-8-8M8 36c5 0 8-3 10-6M12 48c-4-1-7-3-9-7M12 48c5 1 8-1 10-4"/></svg>
<!-- /wp:html --><!-- wp:group {"className":"ak-badge__body","layout":{"type":"default"}} -->
<div class="wp-block-group ak-badge__body"><!-- wp:paragraph {"className":"ak-badge__cap"} -->
<p class="ak-badge__cap"><?php echo wp_kses_post( akinai_cohort_t( 'kda0d13a3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-badge__num sp-count"} -->
<p class="ak-badge__num sp-count">5 <small><?php echo wp_kses_post( akinai_cohort_t( 'k44fdec47' ) ); ?></small></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="ak-laurel ak-laurel--r" viewBox="0 0 24 64" width="24" height="64" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M20 62C8 52 3 38 6 22"/><path d="M6 22c-3-4-3-8-1-12M6 22c5-1 8-4 9-8M8 36c-4-1-7-4-8-8M8 36c5 0 8-3 10-6M12 48c-4-1-7-3-9-7M12 48c5 1 8-1 10-4"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ak-badge","layout":{"type":"default"}} -->
<div class="wp-block-group ak-badge"><!-- wp:html -->
<svg class="ak-laurel" viewBox="0 0 24 64" width="24" height="64" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M20 62C8 52 3 38 6 22"/><path d="M6 22c-3-4-3-8-1-12M6 22c5-1 8-4 9-8M8 36c-4-1-7-4-8-8M8 36c5 0 8-3 10-6M12 48c-4-1-7-3-9-7M12 48c5 1 8-1 10-4"/></svg>
<!-- /wp:html --><!-- wp:group {"className":"ak-badge__body","layout":{"type":"default"}} -->
<div class="wp-block-group ak-badge__body"><!-- wp:paragraph {"className":"ak-badge__cap"} -->
<p class="ak-badge__cap"><?php echo wp_kses_post( akinai_cohort_t( 'ka1f533a8' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-badge__num sp-count"} -->
<p class="ak-badge__num sp-count">12 <small><?php echo wp_kses_post( akinai_cohort_t( 'k9a5287df' ) ); ?></small></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="ak-laurel ak-laurel--r" viewBox="0 0 24 64" width="24" height="64" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M20 62C8 52 3 38 6 22"/><path d="M6 22c-3-4-3-8-1-12M6 22c5-1 8-4 9-8M8 36c-4-1-7-4-8-8M8 36c5 0 8-3 10-6M12 48c-4-1-7-3-9-7M12 48c5 1 8-1 10-4"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ak-hero__photo sp-parallax","layout":{"type":"default"},"style":{"spacing":{}}} -->
<div class="wp-block-group ak-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ak-hero__img"} -->
<figure class="wp-block-image size-full ak-hero__img"><img src="<?php echo akinai_cohort_img( 'img-01-hero-rail.webp' ); ?>" alt="<?php echo esc_attr( akinai_cohort_t( 'a37242245' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ak-booking","layout":{"type":"default"}} -->
<div class="wp-block-group ak-booking"><!-- wp:group {"className":"ak-booking__cell","layout":{"type":"default"}} -->
<div class="wp-block-group ak-booking__cell"><!-- wp:paragraph {"className":"ak-booking__label"} -->
<p class="ak-booking__label"><?php echo wp_kses_post( akinai_cohort_t( 'kb2920ee1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-booking__value"} -->
<p class="ak-booking__value"><?php echo wp_kses_post( akinai_cohort_t( 'k2030e9de' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ak-booking__cell","layout":{"type":"default"}} -->
<div class="wp-block-group ak-booking__cell"><!-- wp:paragraph {"className":"ak-booking__label"} -->
<p class="ak-booking__label"><?php echo wp_kses_post( akinai_cohort_t( 'ka1f533a8' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-booking__value"} -->
<p class="ak-booking__value">12</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ak-booking__cell","layout":{"type":"default"}} -->
<div class="wp-block-group ak-booking__cell"><!-- wp:paragraph {"className":"ak-booking__label"} -->
<p class="ak-booking__label"><?php echo wp_kses_post( akinai_cohort_t( 'ka94b9643' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-booking__value"} -->
<p class="ak-booking__value">€1,450</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ak-booking__cell","layout":{"type":"default"}} -->
<div class="wp-block-group ak-booking__cell"><!-- wp:paragraph {"className":"ak-booking__label"} -->
<p class="ak-booking__label"><?php echo wp_kses_post( akinai_cohort_t( 'kb3c5b21d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ak-booking__value"} -->
<p class="ak-booking__value"><?php echo wp_kses_post( akinai_cohort_t( 'k19c81664' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ak-booking__cta"} -->
<p class="ak-booking__cta"><a href="#reserve"><?php echo wp_kses_post( akinai_cohort_t( 'k0b9b5ea3' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
