<?php
/**
 * Title: Home: diagonal-split hero with viewfinder brackets
 * Slug: nobasu-growth/front-hero
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Description: Rounded-left window on a deep green-black panel with a diagonally cut documentary photo, four emerald viewfinder brackets, a white docked tab, and the sector info bar.
 */
?>
<!-- wp:group {"className":"nb-hero","tagName":"section","align":"full","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull nb-hero"><!-- wp:group {"className":"nb-hero__win","layout":{"type":"default"}} -->
<div class="wp-block-group nb-hero__win"><!-- wp:group {"className":"nb-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group nb-hero__text"><!-- wp:paragraph {"className":"nb-chip nb-chip--dark"} -->
<p class="nb-chip nb-chip--dark"><?php echo esc_html( nobasu_growth_t( 'hero_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"nb-h1"} -->
<h1 class="wp-block-heading nb-h1"><?php echo esc_html( nobasu_growth_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-hero__lead"} -->
<p class="nb-hero__lead"><?php echo esc_html( nobasu_growth_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nb-hero__acts","layout":{"type":"default"}} -->
<div class="wp-block-group nb-hero__acts"><!-- wp:buttons {"className":"nb-btns"} -->
<div class="wp-block-buttons nb-btns"><!-- wp:button {"className":"nb-pill"} -->
<div class="wp-block-button nb-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo nobasu_growth_url( '/contact/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"nb-hero__link"} -->
<p class="nb-hero__link"><a href="#method"><?php echo esc_html( nobasu_growth_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-hero__photo","layout":{"type":"default"}} -->
<div class="wp-block-group nb-hero__photo"><!-- wp:group {"className":"nb-hero__clip","layout":{"type":"default"}} -->
<div class="wp-block-group nb-hero__clip"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nb-hero__img sp-parallax"} -->
<figure class="wp-block-image size-full nb-hero__img sp-parallax"><img src="<?php echo nobasu_growth_img( 'p01-hero.webp' ); ?>" alt="<?php echo nobasu_growth_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tr nb-br--ph" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--br nb-br--ph" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-br nb-br--tl nb-br--pn" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg><svg class="nb-br nb-br--bl nb-br--pn" viewBox="0 0 64 48" width="64" height="48" fill="none" stroke="#0B8F62" stroke-width="8" stroke-linecap="butt" aria-hidden="true" focusable="false"><path d="M4 48V4h60"/></svg>
<!-- /wp:html --><!-- wp:group {"className":"nb-tab","layout":{"type":"default"}} -->
<div class="wp-block-group nb-tab"><!-- wp:html -->
<svg class="nb-tab__i" viewBox="0 0 32 32" width="32" height="32" fill="none" stroke="#0B8F62" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 12 6 5h20l2 7M4 12v2a4 4 0 0 0 8 0 4 4 0 0 0 8 0 4 4 0 0 0 8 0v-2M6 18v9h20v-9M13 27v-6h6v6"/></svg>
<!-- /wp:html --><!-- wp:group {"className":"nb-tab__t","layout":{"type":"default"}} -->
<div class="wp-block-group nb-tab__t"><!-- wp:paragraph {"className":"nb-tab__l"} -->
<p class="nb-tab__l"><?php echo esc_html( nobasu_growth_t( 'tab_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nb-tab__s"} -->
<p class="nb-tab__s"><?php echo esc_html( nobasu_growth_t( 'tab_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-info","layout":{"type":"default"}} -->
<div class="wp-block-group nb-info"><!-- wp:html -->
<div class="nb-info__in"><p class="nb-info__label"><?php echo esc_html( nobasu_growth_t( 'info_label' ) ); ?></p><ul class="nb-info__chips"><li class="nb-chip nb-chip--i"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0B8F62" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 4h2l2 10h9l2-7H6"/><circle cx="9" cy="18" r="1.2"/><circle cx="15" cy="18" r="1.2"/></svg><?php echo esc_html( nobasu_growth_t( 's_grocers' ) ); ?></li><li class="nb-chip nb-chip--i"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0B8F62" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/></svg><?php echo esc_html( nobasu_growth_t( 's_pharm' ) ); ?></li><li class="nb-chip nb-chip--i"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0B8F62" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 21v-9M12 12c-4 0-6-3-6-7 4 0 6 3 6 7zM12 14c3 0 5-2 5-5-3 0-5 2-5 5z"/></svg><?php echo esc_html( nobasu_growth_t( 's_garden' ) ); ?></li><li class="nb-chip nb-chip--i"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0B8F62" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 4h5v16H4zM10 4h5v16h-5zM16.5 5.5l4 .8-3 14-4-.9"/></svg><?php echo esc_html( nobasu_growth_t( 's_books' ) ); ?></li><li class="nb-chip nb-chip--i"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0B8F62" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 14c0-4 3-7 8-7s8 3 8 7v3H4z"/><path d="M9 11l1 2M13 10l1 2"/></svg><?php echo esc_html( nobasu_growth_t( 's_bakery' ) ); ?></li><li class="nb-chip nb-chip--i"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="#0B8F62" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M14 4a4 4 0 0 0-4 5l-6 6 3 3 6-6a4 4 0 0 0 5-4l-2.5 2.5L13 8.5 15.5 6z"/></svg><?php echo esc_html( nobasu_growth_t( 's_hardware' ) ); ?></li></ul><p class="nb-info__reply"><?php echo esc_html( nobasu_growth_t( 'info_reply' ) ); ?></p><a class="nb-round" href="#brief" aria-label="<?php echo nobasu_growth_a( 'info_arrow' ); ?>"><svg class="nb-ar" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->