<?php
/**
 * Title: Front: photo, ink statement panel, institution logo row
 * Slug: rinsho-society/front-hero
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Hero: the full-bleed registration-desk photograph with no text on it; directly under it the ink statement panel inset 12 percent from the left and bleeding off the right edge, with the society name, the promise, one pill and a gradient foot strip; then a row of six member institutions set in type.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-hero","layout":{"type":"default"},"anchor":"top"} -->
<section id="top" class="wp-block-group alignfull rs-hero"><!-- wp:group {"className":"rs-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group rs-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo rinsho_society_img( 'hero-registration-desk.webp' ); ?>" alt="<?php echo esc_attr( 'Volunteer hands a blank badge to a delegate at a registration desk.' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-inkpanel","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel"><!-- wp:group {"className":"rs-inkpanel__a","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel__a"><!-- wp:paragraph {"className":"rs-eyebrow"} -->
<p class="rs-eyebrow"><?php echo wp_kses_post( rinsho_society_t( 'k862c537b' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"rs-h1"} -->
<h1 class="wp-block-heading rs-h1"><?php echo wp_kses_post( rinsho_society_t( 'kc0060165' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-promise"} -->
<p class="rs-promise"><?php echo wp_kses_post( rinsho_society_t( 'kd869e091' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-inkpanel__b","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel__b"><!-- wp:paragraph {"className":"rs-lede"} -->
<p class="rs-lede"><?php echo wp_kses_post( rinsho_society_t( 'ka55a5143' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-inkpanel__row","layout":{"type":"default"}} -->
<div class="wp-block-group rs-inkpanel__row"><!-- wp:buttons {"className":"rs-cta"} -->
<div class="wp-block-buttons rs-cta"><!-- wp:button {"className":"rs-pill"} -->
<div class="wp-block-button rs-pill"><a class="wp-block-button__link wp-element-button" href="#join"><?php echo wp_kses_post( rinsho_society_t( 'k3f8e87c5' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"rs-textlink"} -->
<p class="rs-textlink"><a href="/risk-based-monitoring-site-visits/"><?php echo wp_kses_post( rinsho_society_t( 'k47ac9124' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-logos","layout":{"type":"default"}} -->
<div class="wp-block-group rs-logos"><!-- wp:paragraph {"className":"rs-logos__label"} -->
<p class="rs-logos__label"><?php echo wp_kses_post( rinsho_society_t( 'ka334f9e2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"rs-logos__row","layout":{"type":"default"}} -->
<div class="wp-block-group rs-logos__row"><!-- wp:paragraph {"className":"rs-logos__item"} -->
<p class="rs-logos__item"><a href="/about/#institutions"><?php echo wp_kses_post( rinsho_society_t( 'kb8cd1ea3' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-logos__item"} -->
<p class="rs-logos__item"><a href="/about/#institutions"><?php echo wp_kses_post( rinsho_society_t( 'k7890ad4d' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-logos__item"} -->
<p class="rs-logos__item"><a href="/about/#institutions"><?php echo wp_kses_post( rinsho_society_t( 'k36eecb1d' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-logos__item"} -->
<p class="rs-logos__item"><a href="/about/#institutions"><?php echo wp_kses_post( rinsho_society_t( 'kd602cf47' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-logos__item"} -->
<p class="rs-logos__item"><a href="/about/#institutions"><?php echo wp_kses_post( rinsho_society_t( 'k5c00fd8a' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-logos__item"} -->
<p class="rs-logos__item"><a href="/about/#institutions"><?php echo wp_kses_post( rinsho_society_t( 'kb69c3991' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
