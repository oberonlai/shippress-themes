<?php
/**
 * Title: Home: photo over violet panel with booking bar
 * Slug: mondou-academy/front-hero
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed practice-interview photograph (slow parallax), then a solid violet panel with the cohort name, strapline, caps link, a short paragraph and a booking bar for the next lab.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-hero","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull mo-hero"><!-- wp:group {"className":"mo-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group mo-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo mondou_academy_img( 'img-01.webp' ); ?>" alt="<?php echo mondou_academy_a( 'alt_img01' ); ?>" width="1800" height="771" loading="eager" fetchpriority="high"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group mo-hero__panel"><!-- wp:group {"className":"mo-in mo-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-hero__grid"><!-- wp:group {"className":"mo-hero__l","layout":{"type":"default"}} -->
<div class="wp-block-group mo-hero__l"><!-- wp:heading {"level":1,"fontSize":"huge","className":"mo-h1"} -->
<h1 class="wp-block-heading mo-h1 has-huge-font-size"><?php echo esc_html( mondou_academy_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-strap"} -->
<p class="mo-strap"><?php echo esc_html( mondou_academy_t( 'hero_strap' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-caps mo-caps--cyan"} -->
<p class="mo-caps mo-caps--cyan"><a href="#labs"><?php echo esc_html( mondou_academy_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-hero__r","layout":{"type":"default"}} -->
<div class="wp-block-group mo-hero__r"><!-- wp:paragraph {"className":"mo-hero__p"} -->
<p class="mo-hero__p"><?php echo esc_html( mondou_academy_t( 'hero_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-in mo-bar","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-bar"><!-- wp:group {"className":"mo-bar__cell","layout":{"type":"default"}} -->
<div class="wp-block-group mo-bar__cell"><!-- wp:paragraph {"className":"mo-cap"} -->
<p class="mo-cap"><?php echo esc_html( mondou_academy_t( 'bar_next_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-val"} -->
<p class="mo-val"><?php echo esc_html( mondou_academy_t( 'bar_next_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-bar__cell","layout":{"type":"default"}} -->
<div class="wp-block-group mo-bar__cell"><!-- wp:paragraph {"className":"mo-cap"} -->
<p class="mo-cap"><?php echo esc_html( mondou_academy_t( 'bar_seats_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-val"} -->
<p class="mo-val"><span class="mo-dot" aria-hidden="true"></span><?php echo esc_html( mondou_academy_t( 'bar_seats_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-bar__cell","layout":{"type":"default"}} -->
<div class="wp-block-group mo-bar__cell"><!-- wp:paragraph {"className":"mo-cap"} -->
<p class="mo-cap"><?php echo esc_html( mondou_academy_t( 'bar_format_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-val"} -->
<p class="mo-val"><?php echo esc_html( mondou_academy_t( 'bar_format_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"mo-btns mo-bar__btn"} -->
<div class="wp-block-buttons mo-btns mo-bar__btn"><!-- wp:button {"className":"mo-pill mo-pill--white"} -->
<div class="wp-block-button mo-pill mo-pill--white"><a class="wp-block-button__link wp-element-button" href="#reserve"><?php echo esc_html( mondou_academy_t( 'cta_reserve' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
