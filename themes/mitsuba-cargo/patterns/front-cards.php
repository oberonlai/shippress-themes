<?php
/**
 * Title: The first run: three outlined run cards
 * Slug: mitsuba-cargo/front-cards
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, launch, landing
 * Viewport Width: 1440
 * Description: Three square, hairline-bordered cards with a 3:2 photograph, a tracked tag, a heavy name, a grey figure line and a right-aligned More link.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"load","align":"full","className":"mc-sec mc-load","layout":{"type":"default"}} -->
<section id="load" class="wp-block-group alignfull mc-sec mc-load"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:group {"className":"mc-sechead","layout":{"type":"default"}} -->
<div class="wp-block-group mc-sechead"><!-- wp:heading {"className":"mc-h2"} -->
<h2 class="wp-block-heading mc-h2"><?php echo esc_html( mitsuba_cargo_t( 'load_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-more mc-more--head"} -->
<p class="mc-more mc-more--head"><a href="<?php echo mitsuba_cargo_url( '/the-bike/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'load_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mc-cards sp-stagger"><!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mc-ph mc-ph--32"} -->
<figure class="wp-block-image size-full mc-ph mc-ph--32"><img src="<?php echo mitsuba_cargo_img( 'card-box-load.webp' ); ?>" alt="<?php echo mitsuba_cargo_a( 'alt_box' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'card_tag' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'c1_name' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'c1_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'c1_desc' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-more"} -->
<p class="mc-more"><a href="<?php echo mitsuba_cargo_url( '/the-bike/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'card_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mc-ph mc-ph--32"} -->
<figure class="wp-block-image size-full mc-ph mc-ph--32"><img src="<?php echo mitsuba_cargo_img( 'card-battery-swap.webp' ); ?>" alt="<?php echo mitsuba_cargo_a( 'alt_battery' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'card_tag' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'c2_name' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'c2_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'c2_desc' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-more"} -->
<p class="mc-more"><a href="<?php echo mitsuba_cargo_url( '/the-bike/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'card_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mc-ph mc-ph--32"} -->
<figure class="wp-block-image size-full mc-ph mc-ph--32"><img src="<?php echo mitsuba_cargo_img( 'card-shop-row.webp' ); ?>" alt="<?php echo mitsuba_cargo_a( 'alt_shops' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"mc-eyebrow"} -->
<p class="mc-eyebrow"><?php echo esc_html( mitsuba_cargo_t( 'card_tag' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mc-card__name"} -->
<h3 class="wp-block-heading mc-card__name"><?php echo esc_html( mitsuba_cargo_t( 'c3_name' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-card__fig"} -->
<p class="mc-card__fig"><?php echo esc_html( mitsuba_cargo_t( 'c3_fig' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-card__desc"} -->
<p class="mc-card__desc"><?php echo esc_html( mitsuba_cargo_t( 'c3_desc' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-more"} -->
<p class="mc-more"><a href="<?php echo mitsuba_cargo_url( '/the-bike/' ); ?>"><?php echo esc_html( mitsuba_cargo_t( 'card_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
