<?php
/**
 * Title: Home: two-photo seam hero, frosted rate plate, title below, stats row
 * Slug: arata-residences/front-hero
 * Categories: arata-residences
 * Keywords: hotel, crew, extended stay, hero
 * Viewport Width: 1440
 * Description: Two low-key photographs edge to edge at 75/25 with a frosted rate plate across the seam, then the headline and lede below the photos and a row of four booking facts that count up once.
 */
?>
<!-- wp:group {"className":"ar-hero","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-hero"><!-- wp:group {"className":"ar-seam","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ar-seam"><!-- wp:group {"className":"ar-seam__main sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ar-seam__main sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo arata_residences_img( 'img-01-room-dusk.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-seam__strip","layout":{"type":"default"}} -->
<div class="wp-block-group ar-seam__strip"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo arata_residences_img( 'img-02-window-bus.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-plate","layout":{"type":"default"}} -->
<div class="wp-block-group ar-plate"><!-- wp:paragraph {"className":"ar-plate__eyebrow"} -->
<p class="ar-plate__eyebrow"><?php echo esc_html( arata_residences_t( 'plate_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-plate__rate"} -->
<p class="ar-plate__rate"><?php echo esc_html( arata_residences_t( 'plate_rate' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-plate__sub"} -->
<p class="ar-plate__sub"><?php echo esc_html( arata_residences_t( 'plate_sub' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-plate__link"} -->
<p class="ar-plate__link"><a href="#open-weeks"><?php echo esc_html( arata_residences_t( 'plate_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-in ar-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-hero__text"><!-- wp:heading {"level":1,"className":"ar-h1"} -->
<h1 class="wp-block-heading ar-h1"><?php echo esc_html( arata_residences_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:group {"className":"ar-hero__side","layout":{"type":"default"}} -->
<div class="wp-block-group ar-hero__side"><!-- wp:paragraph {"className":"ar-lede"} -->
<p class="ar-lede"><?php echo esc_html( arata_residences_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ar-hero__btns"} -->
<div class="wp-block-buttons ar-hero__btns"><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="#reserve"><?php echo esc_html( arata_residences_t( 'hero_cta' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"ar-btn ar-btn--ghost"} -->
<div class="wp-block-button ar-btn ar-btn--ghost"><a class="wp-block-button__link wp-element-button" href="#open-weeks"><?php echo esc_html( arata_residences_t( 'hero_cta2' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-in ar-stats","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-stats"><!-- wp:group {"className":"ar-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ar-stat"><!-- wp:paragraph {"className":"ar-stat__n sp-count"} -->
<p class="ar-stat__n sp-count"><?php echo esc_html( arata_residences_t( 'stat1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-stat__l"} -->
<p class="ar-stat__l"><?php echo esc_html( arata_residences_t( 'stat1_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ar-stat"><!-- wp:paragraph {"className":"ar-stat__n sp-count"} -->
<p class="ar-stat__n sp-count"><?php echo esc_html( arata_residences_t( 'stat2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-stat__l"} -->
<p class="ar-stat__l"><?php echo esc_html( arata_residences_t( 'stat2_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ar-stat"><!-- wp:paragraph {"className":"ar-stat__n sp-count"} -->
<p class="ar-stat__n sp-count"><?php echo esc_html( arata_residences_t( 'stat3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-stat__l"} -->
<p class="ar-stat__l"><?php echo esc_html( arata_residences_t( 'stat3_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ar-stat"><!-- wp:paragraph {"className":"ar-stat__n sp-count"} -->
<p class="ar-stat__n sp-count"><?php echo esc_html( arata_residences_t( 'stat4_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-stat__l"} -->
<p class="ar-stat__l"><?php echo esc_html( arata_residences_t( 'stat4_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
