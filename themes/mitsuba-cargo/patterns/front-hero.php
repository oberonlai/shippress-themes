<?php
/**
 * Title: Hero: framed strip window beside a heavy headline, booking bar docked
 * Slug: mitsuba-cargo/front-hero
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, launch, landing
 * Viewport Width: 1440
 * Description: A 2.3:1 framed photograph in a strip window beside the headline column (caps line, lead, one pill), with a three-cell booking bar docked under both.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mc-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-hero"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:columns {"className":"mc-hero__cols"} -->
<div class="wp-block-columns mc-hero__cols"><!-- wp:column {"width":"36%","className":"mc-hero__text"} -->
<div class="wp-block-column mc-hero__text" style="flex-basis:36%"><!-- wp:heading {"level":1,"className":"mc-h1 mc-fade"} -->
<h1 class="wp-block-heading mc-h1 mc-fade"><?php echo esc_html( mitsuba_cargo_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-caps mc-fade mc-fade--2"} -->
<p class="mc-caps mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'hero_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lead mc-fade mc-fade--2"} -->
<p class="mc-lead mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-hero__act mc-fade mc-fade--3","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__act mc-fade mc-fade--3"><!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="#reserve"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"mc-textlink"} -->
<p class="mc-textlink"><a href="#load"><?php echo esc_html( mitsuba_cargo_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%","className":"mc-hero__photo"} -->
<div class="wp-block-column mc-hero__photo" style="flex-basis:60%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mc-hero__win"} -->
<figure class="wp-block-image size-full mc-hero__win"><img src="<?php echo mitsuba_cargo_img( 'hero-kerb-load.webp' ); ?>" alt="<?php echo mitsuba_cargo_a( 'alt_hero' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"mc-bar","layout":{"type":"default"}} -->
<div class="wp-block-group mc-bar"><!-- wp:group {"className":"mc-cell","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cell"><!-- wp:paragraph {"className":"mc-cell__k"} -->
<p class="mc-cell__k"><?php echo esc_html( mitsuba_cargo_t( 'bar_k1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mc-cell__v"} -->
<p class="mc-cell__v"><?php echo esc_html( mitsuba_cargo_t( 'bar_v1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-cell","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cell"><!-- wp:paragraph {"className":"mc-cell__k"} -->
<p class="mc-cell__k"><?php echo esc_html( mitsuba_cargo_t( 'bar_k2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mc-cell__v"} -->
<p class="mc-cell__v"><?php echo esc_html( mitsuba_cargo_t( 'bar_v2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-cell","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cell"><!-- wp:paragraph {"className":"mc-cell__k"} -->
<p class="mc-cell__k"><?php echo esc_html( mitsuba_cargo_t( 'bar_k3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mc-cell__v"} -->
<p class="mc-cell__v"><?php echo esc_html( mitsuba_cargo_t( 'bar_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-cell mc-cell--cta","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cell mc-cell--cta"><!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="#reserve"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
