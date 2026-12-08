<?php
/**
 * Title: Front: inset banner hero with the docked booking bar
 * Slug: kimeru-academy/front-hero
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: White ground, a 12px-radius banner: sunflower half with the ink tag-box headline, the whiteboard-demo photograph on the right half, a corner tag on the seam and the ink countdown booking bar docked over the foot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"top","className":"ki-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-hero" id="top"><!-- wp:group {"className":"ki-in ki-in--1248","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1248"><!-- wp:group {"className":"ki-banner","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner"><!-- wp:group {"className":"ki-banner__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner__panel"><!-- wp:paragraph {"className":"ki-kicker"} -->
<p class="ki-kicker"><?php echo esc_html( kimeru_academy_t( 'hero_kicker' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display","className":"ki-h1"} -->
<h1 class="wp-block-heading ki-h1 has-display-font-size"><span class="ki-box"><?php echo esc_html( kimeru_academy_t( 'h1_a' ) ); ?></span> <span class="ki-box"><?php echo esc_html( kimeru_academy_t( 'h1_b' ) ); ?><span class="ki-caret" aria-hidden="true"></span></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-lede"} -->
<p class="ki-lede"><?php echo esc_html( kimeru_academy_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-textlink"} -->
<p class="ki-textlink"><a href="#syllabus"><?php echo esc_html( kimeru_academy_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-banner__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner__photo sp-parallax"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo kimeru_academy_img( 'img-01.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ki-corner"} -->
<p class="ki-corner"><?php echo esc_html( kimeru_academy_t( 'hero_tag' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-bar","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar"><!-- wp:group {"className":"ki-bar__when","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar__when"><!-- wp:paragraph {"className":"ki-bar__label"} -->
<p class="ki-bar__label"><?php echo esc_html( kimeru_academy_t( 'bar_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-bar__date"} -->
<p class="ki-bar__date"><time datetime="2027-01-07T17:00:00+01:00"><?php echo esc_html( kimeru_academy_t( 'bar_date' ) ); ?></time></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ki-countdown" role="group"><span class="ki-tile" data-u="d" aria-hidden="true">06</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_days' ) ); ?></span><span class="ki-tile" data-u="h" aria-hidden="true">14</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_hours' ) ); ?></span><span class="ki-tile" data-u="m" aria-hidden="true">30</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_min' ) ); ?></span><span class="ki-sr"><?php echo esc_html( kimeru_academy_t( 'cd_sr' ) ); ?></span></div>
<!-- /wp:html --><!-- wp:group {"className":"ki-bar__seat","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar__seat"><!-- wp:paragraph {"className":"ki-bar__seatline"} -->
<p class="ki-bar__seatline"><?php echo esc_html( kimeru_academy_t( 'bar_seats' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<span class="ki-seatbar" style="--ki-fill:78.6%" aria-hidden="true"><i></i></span>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"ki-bar__cta"} -->
<div class="wp-block-buttons ki-bar__cta"><!-- wp:button {"className":"ki-btn"} -->
<div class="wp-block-button ki-btn"><a class="wp-block-button__link wp-element-button" href="#book"><?php echo esc_html( kimeru_academy_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ki-meta"} -->
<p class="ki-meta"><span><?php echo esc_html( kimeru_academy_t( 'meta_a' ) ); ?></span><span><?php echo esc_html( kimeru_academy_t( 'meta_b' ) ); ?></span><span><?php echo esc_html( kimeru_academy_t( 'meta_c' ) ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
