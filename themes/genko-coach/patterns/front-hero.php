<?php
/**
 * Title: Home: diagonal hero with the info bar
 * Slug: genko-coach/front-hero
 * Categories: genko-coach
 * Keywords: hero, diagonal, book coach
 * Viewport Width: 1440
 * Inserter: no
 * Description: A manuscript photograph cut by a diagonal seam over a pale sky band, a white sheet with a U-shaped window holding one galley and two vertical lines; the coach name below the band; a stone info bar with the next window and the single action.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gk-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gk-hero"><!-- wp:group {"className":"gk-band","layout":{"type":"default"}} -->
<div class="wp-block-group gk-band"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-band__ms sp-parallax"} -->
<figure class="wp-block-image size-full gk-band__ms sp-parallax"><img src="<?php echo genko_coach_img( 'hero-manuscript.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"gk-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group gk-sheet"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-window sp-parallax"} -->
<figure class="wp-block-image size-full gk-window sp-parallax"><img src="<?php echo genko_coach_img( 'hero-galley.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--l"} -->
<p class="gk-vert gk-vert--l"><?php echo esc_html( genko_coach_t( 'pair_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-vert gk-vert--r gk-ring"} -->
<p class="gk-vert gk-vert--r gk-ring"><?php echo esc_html( genko_coach_t( 'pair_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gk-pairline gk-ring"} -->
<p class="gk-pairline gk-ring"><?php echo esc_html( genko_coach_t( 'pair_line' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"gk-intro","layout":{"type":"default"}} -->
<div class="wp-block-group gk-intro"><!-- wp:group {"className":"gk-intro__main","layout":{"type":"default"}} -->
<div class="wp-block-group gk-intro__main"><!-- wp:paragraph {"className":"gk-eyebrow"} -->
<p class="gk-eyebrow"><?php echo esc_html( genko_coach_t( 'eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"gk-h1"} -->
<h1 class="wp-block-heading gk-h1"><?php echo esc_html( genko_coach_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-coachline"} -->
<p class="gk-coachline"><?php echo esc_html( genko_coach_t( 'hero_coach' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gk-lead"} -->
<p class="gk-lead"><?php echo esc_html( genko_coach_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-info","layout":{"type":"default"}} -->
<div class="wp-block-group gk-info"><!-- wp:group {"className":"gk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group gk-info__cell"><!-- wp:paragraph {"className":"gk-info__k"} -->
<p class="gk-info__k"><?php echo esc_html( genko_coach_t( 'info_k1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-info__v"} -->
<p class="gk-info__v"><?php echo esc_html( genko_coach_t( 'next_window' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group gk-info__cell"><!-- wp:paragraph {"className":"gk-info__k"} -->
<p class="gk-info__k"><?php echo esc_html( genko_coach_t( 'info_k2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-info__v"} -->
<p class="gk-info__v"><?php echo esc_html( genko_coach_t( 'info_v2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group gk-info__cell"><!-- wp:paragraph {"className":"gk-info__k"} -->
<p class="gk-info__k"><?php echo esc_html( genko_coach_t( 'info_k3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-info__v"} -->
<p class="gk-info__v"><?php echo esc_html( genko_coach_t( 'info_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"gk-btns gk-info__btn"} -->
<div class="wp-block-buttons gk-btns gk-info__btn"><!-- wp:button {"className":"gk-btn gk-btn--white"} -->
<div class="wp-block-button gk-btn gk-btn--white"><a class="wp-block-button__link wp-element-button" href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
