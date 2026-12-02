<?php
/**
 * Title: Home: split photo hero with week-tile row
 * Slug: miru-academy/front-hero
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Home: split photo hero with week-tile row
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-hero"><!-- wp:group {"className":"mi-wrap mi-hero__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap mi-hero__wrap"><!-- wp:group {"className":"mi-hero__top","layout":{"type":"default"}} -->
<div class="wp-block-group mi-hero__top"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mi-hero__photo sp-parallax"} -->
<figure class="wp-block-image size-full mi-hero__photo sp-parallax"><img src="<?php echo miru_academy_img( 'img-01.webp' ); ?>" alt="<?php echo miru_academy_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"mi-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group mi-hero__panel"><!-- wp:paragraph {"className":"mi-hero__eyebrow"} -->
<p class="mi-hero__eyebrow"><?php echo esc_html( miru_academy_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-hero__date"} -->
<p class="mi-hero__date"><?php echo esc_html( miru_academy_t( 'hero_date' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"mi-hero__facts"} -->
<ul class="wp-block-list mi-hero__facts"><!-- wp:list-item -->
<li><?php echo esc_html( miru_academy_t( 'hero_fact1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( miru_academy_t( 'hero_fact2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( miru_academy_t( 'hero_fact3' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:separator {"className":"mi-hero__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity mi-hero__rule"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"className":"mi-hero__link"} -->
<p class="mi-hero__link"><a href="<?php echo miru_academy_url( '/curriculum/' ); ?>"><?php echo esc_html( miru_academy_t( 'hero_map' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-hero__mid","layout":{"type":"default"}} -->
<div class="wp-block-group mi-hero__mid"><!-- wp:group {"className":"mi-hero__card","layout":{"type":"default"}} -->
<div class="wp-block-group mi-hero__card"><!-- wp:heading {"level":1,"className":"mi-hero__h1"} -->
<h1 class="wp-block-heading mi-hero__h1"><?php echo esc_html( miru_academy_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-hero__side","layout":{"type":"default"}} -->
<div class="wp-block-group mi-hero__side"><!-- wp:paragraph {"className":"mi-hero__lead"} -->
<p class="mi-hero__lead"><?php echo esc_html( miru_academy_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"mi-btn--ghost"} -->
<div class="wp-block-button mi-btn--ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo miru_academy_url( '/apply/' ); ?>"><?php echo esc_html( miru_academy_t( 'hero_ghost' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"mi-hero__side-p"} -->
<p class="mi-hero__side-p"><?php echo esc_html( miru_academy_t( 'hero_side1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-strip","layout":{"type":"default"}} -->
<div class="wp-block-group mi-strip"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:group {"className":"mi-tiles","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tiles"><!-- wp:group {"className":"mi-tile","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tile"><!-- wp:html -->
<svg class="mi-tile__icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 5h16l-6 7v6l-4 2v-8z"/></svg>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"mi-tile__l"} -->
<p class="mi-tile__l"><?php echo esc_html( miru_academy_t( 'tile1_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-tile__t"} -->
<h3 class="wp-block-heading mi-tile__t"><?php echo esc_html( miru_academy_t( 'tile1_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tile__d"} -->
<p class="mi-tile__d"><?php echo esc_html( miru_academy_t( 'tile1_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tile","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tile"><!-- wp:html -->
<svg class="mi-tile__icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 20V10M12 20V4M19 20v-7"/></svg>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"mi-tile__l"} -->
<p class="mi-tile__l"><?php echo esc_html( miru_academy_t( 'tile2_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-tile__t"} -->
<h3 class="wp-block-heading mi-tile__t"><?php echo esc_html( miru_academy_t( 'tile2_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tile__d"} -->
<p class="mi-tile__d"><?php echo esc_html( miru_academy_t( 'tile2_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tile mi-tile--photo","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tile mi-tile--photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mi-tile__img"} -->
<figure class="wp-block-image size-full mi-tile__img"><img src="<?php echo miru_academy_img( 'img-02.webp' ); ?>" alt="<?php echo miru_academy_a( 'alt_img02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tile","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tile"><!-- wp:html -->
<svg class="mi-tile__icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-3.5 2.7-6 6-6s6 2.5 6 6M15 14.5c3 0 6 1.5 6 5.5"/></svg>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"mi-tile__l"} -->
<p class="mi-tile__l"><?php echo esc_html( miru_academy_t( 'tile4_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-tile__t"} -->
<h3 class="wp-block-heading mi-tile__t"><?php echo esc_html( miru_academy_t( 'tile4_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tile__d"} -->
<p class="mi-tile__d"><?php echo esc_html( miru_academy_t( 'tile4_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-tile","layout":{"type":"default"}} -->
<div class="wp-block-group mi-tile"><!-- wp:html -->
<svg class="mi-tile__icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 12a8 8 0 0 1 14-5.3L20 9M20 4v5h-5M20 12a8 8 0 0 1-14 5.3L4 15M4 20v-5h5"/></svg>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"mi-tile__l"} -->
<p class="mi-tile__l"><?php echo esc_html( miru_academy_t( 'tile5_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-tile__t"} -->
<h3 class="wp-block-heading mi-tile__t"><?php echo esc_html( miru_academy_t( 'tile5_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-tile__d"} -->
<p class="mi-tile__d"><?php echo esc_html( miru_academy_t( 'tile5_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-disc","layout":{"type":"default"}} -->
<div class="wp-block-group mi-disc"><!-- wp:paragraph {"className":"mi-disc__icon"} -->
<p class="mi-disc__icon"><span class="mi-disc__arrow" aria-hidden="true"></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-disc__t"} -->
<p class="mi-disc__t"><a href="<?php echo miru_academy_url( '/apply/' ); ?>"><?php echo esc_html( miru_academy_t( 'hero_disc' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
