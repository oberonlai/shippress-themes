<?php
/**
 * Title: Front: diagonal-split hero on a solid panel
 * Slug: koeage-academy/front-hero
 * Categories: koeage-academy
 * Keywords: front page, hero
 * Viewport Width: 1440
 * Inserter: no
 * Description: Pale solid panel with eyebrow, two-line heading, bold-led lead and one maroon button; a photograph of a founder at a small lectern fills the right half behind a steep diagonal cut and drifts slowly on scroll; a Run-through tab sits on the cut.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-hero"><!-- wp:group {"className":"ka-cut ka-cut--hero","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cut ka-cut--hero"><!-- wp:group {"className":"sp-parallax ka-cut__layer","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax ka-cut__layer"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo koeage_academy_img( 'k1.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_k1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-hero__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-hero__in"><!-- wp:group {"className":"ka-hero__copy","layout":{"type":"default"}} -->
<div class="wp-block-group ka-hero__copy"><!-- wp:paragraph {"className":"ka-tab"} -->
<p class="ka-tab"><?php echo esc_html( koeage_academy_t( 'hero_tab' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ka-eyebrow"} -->
<p class="ka-eyebrow"><?php echo esc_html( koeage_academy_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ka-hero__h1"} -->
<h1 class="wp-block-heading ka-hero__h1"><?php echo koeage_academy_lines( 'hero_h1' ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-hero__lead"} -->
<p class="ka-hero__lead"><strong><?php echo esc_html( koeage_academy_t( 'hero_lead_b' ) ); ?></strong> <?php echo esc_html( koeage_academy_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ka-hero__cta","layout":{"type":"default"}} -->
<div class="wp-block-group ka-hero__cta"><!-- wp:buttons {"className":"ka-btns"} -->
<div class="wp-block-buttons ka-btns"><!-- wp:button {"className":"ka-btn"} -->
<div class="wp-block-button ka-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo koeage_academy_url( '/apply/' ); ?>"><?php echo esc_html( koeage_academy_t( 'hero_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"ka-textlink"} -->
<p class="ka-textlink"><a href="<?php echo koeage_academy_url( '/method/' ); ?>"><?php echo esc_html( koeage_academy_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
