<?php
/**
 * Title: Front: hero
 * Slug: seiyaku-academy/front-hero
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed low-key photo with a solid cobalt headline panel, a night stats row and a cropped sheet peeking from the corner.
 */
?>
<!-- wp:group {"className":"sy-hero","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-hero"><!-- wp:cover {"url":"<?php echo seiyaku_academy_img( 'hero-redline-room.webp' ); ?>","dimRatio":0,"focalPoint":{"x":0.62,"y":0.4},"minHeight":580,"minHeightUnit":"px","isDark":false,"className":"sy-hero__photo sp-parallax","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light sy-hero__photo sp-parallax" style="min-height:580px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( seiyaku_academy_t( 'ad51731af' ) ); ?>" src="<?php echo seiyaku_academy_img( 'hero-redline-room.webp' ); ?>" style="object-position:62% 40%" data-object-fit="cover" data-object-position="62% 40%"/><div class="wp-block-cover__inner-container"></div></div>
<!-- /wp:cover --><!-- wp:group {"className":"sy-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sy-hero__panel"><!-- wp:paragraph {"className":"sy-kicker"} -->
<p class="sy-kicker"><?php echo esc_html( seiyaku_academy_t( 'k114d47c7' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1"} -->
<h1 class="wp-block-heading sy-h1"><?php echo esc_html( seiyaku_academy_t( 'k913dbd10' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( seiyaku_academy_t( 'kfd58b084' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"sy-btns sy-hero__btns"} -->
<div class="wp-block-buttons sy-btns sy-hero__btns"><!-- wp:button {"className":"sy-cta"} -->
<div class="wp-block-button sy-cta"><a class="wp-block-button__link wp-element-button" href="#enrol"><?php echo esc_html( seiyaku_academy_t( 'k15cd8808' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"sy-pill sy-pill--light"} -->
<div class="wp-block-button sy-pill sy-pill--light"><a class="wp-block-button__link wp-element-button" href="#playbook"><?php echo esc_html( seiyaku_academy_t( 'k686f4f60' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-hero__foot","layout":{"type":"default"}} -->
<div class="wp-block-group sy-hero__foot"><!-- wp:group {"className":"sy-stats","layout":{"type":"default"}} -->
<div class="wp-block-group sy-stats"><!-- wp:group {"className":"sy-stat sy-stat--a","layout":{"type":"default"}} -->
<div class="wp-block-group sy-stat sy-stat--a"><!-- wp:paragraph {"className":"sy-stat__n"} -->
<p class="sy-stat__n"><?php echo esc_html( seiyaku_academy_t( 'kc9f0f895' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-stat__c"} -->
<p class="sy-stat__c"><?php echo esc_html( seiyaku_academy_t( 'kebd0f4dd' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-stat sy-stat--b","layout":{"type":"default"}} -->
<div class="wp-block-group sy-stat sy-stat--b"><!-- wp:paragraph {"className":"sy-stat__n"} -->
<p class="sy-stat__n"><?php echo esc_html( seiyaku_academy_t( 'k9872ed9f' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-stat__c"} -->
<p class="sy-stat__c"><?php echo esc_html( seiyaku_academy_t( 'k3b5b249d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-stat sy-stat--c","layout":{"type":"default"}} -->
<div class="wp-block-group sy-stat sy-stat--c"><!-- wp:paragraph {"className":"sy-stat__n"} -->
<p class="sy-stat__n"><?php echo esc_html( seiyaku_academy_t( 'k1679091c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-stat__c"} -->
<p class="sy-stat__c"><?php echo esc_html( seiyaku_academy_t( 'k3ae3b3e8' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-sheet sy-sheet--a sy-sheet--peek","layout":{"type":"default"}} -->
<div class="wp-block-group sy-sheet sy-sheet--a sy-sheet--peek"><!-- wp:paragraph {"className":"sy-sheet__title"} -->
<p class="sy-sheet__title"><?php echo esc_html( seiyaku_academy_t( 'keacdca25' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-row"} -->
<p class="sy-row"><?php echo wp_kses_post( seiyaku_academy_t( 'kd91f9cd5' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-row"} -->
<p class="sy-row"><?php echo wp_kses_post( seiyaku_academy_t( 'k188f2c91' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-row"} -->
<p class="sy-row"><?php echo wp_kses_post( seiyaku_academy_t( 'k738a105c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-row"} -->
<p class="sy-row"><?php echo wp_kses_post( seiyaku_academy_t( 'k7882e730' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-row"} -->
<p class="sy-row"><?php echo wp_kses_post( seiyaku_academy_t( 'k2f64f145' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
