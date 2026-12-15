<?php
/**
 * Title: Home: coaching windows
 * Slug: genko-coach/front-windows
 * Categories: genko-coach
 * Keywords: services, tabs, cards
 * Viewport Width: 1440
 * Description: A tab row with Windows active, a heading and a row of four square cards with ochre label bars that bleeds off the right edge.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"windows","className":"gk-sec gk-windows","layout":{"type":"default"}} -->
<section id="windows" class="wp-block-group alignfull gk-sec gk-windows"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap">
<!-- wp:group {"tagName":"nav","className":"gk-tabs","layout":{"type":"default"}} -->
<nav class="wp-block-group gk-tabs" aria-label="<?php echo genko_coach_a( 'tabs_aria' ); ?>"><!-- wp:paragraph {"className":"gk-tab is-active"} -->
<p class="gk-tab is-active"><a href="<?php echo genko_coach_url( '/#windows' ); ?>" aria-current="true"><?php echo esc_html( genko_coach_t( 'tab_windows' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/#method' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_method' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/#notes' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_notes' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_book' ) ); ?></a></p>
<!-- /wp:paragraph --></nav>
<!-- /wp:group -->


<!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'windows_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-cards sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group gk-cards sp-reveal sp-reveal--up"><!-- wp:group {"className":"gk-cardrow","layout":{"type":"default"}} -->
<div class="wp-block-group gk-cardrow">
<!-- wp:group {"className":"gk-card","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'c1_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><?php echo esc_html( genko_coach_t( 'c1_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'c1_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__price"} -->
<p class="gk-card__price"><?php echo esc_html( genko_coach_t( 'c1_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-card__img"} -->
<figure class="wp-block-image size-full gk-card__img"><img src="<?php echo genko_coach_img( 'card-read.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-card","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'c2_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><?php echo esc_html( genko_coach_t( 'c2_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'c2_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__price"} -->
<p class="gk-card__price"><?php echo esc_html( genko_coach_t( 'c2_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-card__img"} -->
<figure class="wp-block-image size-full gk-card__img"><img src="<?php echo genko_coach_img( 'card-proposal.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p05' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-card","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'c3_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><?php echo esc_html( genko_coach_t( 'c3_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'c3_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__price"} -->
<p class="gk-card__price"><?php echo esc_html( genko_coach_t( 'c3_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-card__img"} -->
<figure class="wp-block-image size-full gk-card__img"><img src="<?php echo genko_coach_img( 'card-window.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p06' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-card","layout":{"type":"default"}} -->
<div class="wp-block-group gk-card"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'c4_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-card__t"} -->
<h3 class="wp-block-heading gk-card__t"><?php echo esc_html( genko_coach_t( 'c4_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-card__d"} -->
<p class="gk-card__d"><?php echo esc_html( genko_coach_t( 'c4_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-card__price"} -->
<p class="gk-card__price"><?php echo esc_html( genko_coach_t( 'c4_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"gk-card__img"} -->
<figure class="wp-block-image size-full gk-card__img"><img src="<?php echo genko_coach_img( 'card-edit.webp' ); ?>" alt="<?php echo genko_coach_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
