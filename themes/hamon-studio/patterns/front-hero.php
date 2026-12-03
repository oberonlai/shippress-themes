<?php
/**
 * Title: Home: hero
 * Slug: hamon-studio/front-hero
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: Photograph flush left at 60 per cent, olive panel at 40 per cent, booking bar beneath.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-hero"><!-- wp:group {"className":"hm-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-hero__img"} -->
<figure class="wp-block-image size-full hm-hero__img"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/p01-hero.webp' ) ); ?>" alt="<?php echo esc_attr( hamon_studio_t( 'alt_p01' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"hm-edge-label"} -->
<p class="hm-edge-label"><?php echo esc_html( hamon_studio_t( 'edge_home' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__panel"><!-- wp:group {"className":"hm-hero__top","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__top"><!-- wp:paragraph {"className":"hm-eyebrow"} -->
<p class="hm-eyebrow"><?php echo esc_html( hamon_studio_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"hm-hero__title"} -->
<h1 class="wp-block-heading hm-hero__title"><?php echo esc_html( hamon_studio_t( 'hero_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-hero__lead"} -->
<p class="hm-hero__lead"><?php echo esc_html( hamon_studio_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-hero__foot","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__foot"><!-- wp:paragraph {"className":"hm-foot-cap"} -->
<p class="hm-foot-cap"><?php echo esc_html( hamon_studio_t( 'hero_frame' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-foot-name"} -->
<p class="hm-foot-name"><?php echo esc_html( hamon_studio_t( 'hero_name' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"hamon-studio/booking-bar"} /--></section>
<!-- /wp:group -->
