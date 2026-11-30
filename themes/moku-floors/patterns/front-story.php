<?php
/**
 * Title: Front: compare first, order second
 * Slug: moku-floors/front-story
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Story of the showroom: three paragraphs, the founder at the bench and an outline pill.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mk-sec mk-story","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mk-sec mk-story"><!-- wp:group {"className":"mk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap"><!-- wp:group {"className":"mk-titlerow ","layout":{"type":"default"}} -->
<div class="wp-block-group mk-titlerow "><!-- wp:heading {"level":2,"className":"mk-title"} -->
<h2 class="wp-block-heading mk-title"><?php echo esc_html( moku_floors_t( 's2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-sub"} -->
<p class="mk-sub"><?php echo esc_html( moku_floors_t( 's2_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-story__cols","layout":{"type":"default"}} -->
<div class="wp-block-group mk-story__cols"><!-- wp:group {"className":"mk-story__txt","layout":{"type":"default"}} -->
<div class="wp-block-group mk-story__txt"><!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 's2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 's2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-body"} -->
<p class="mk-body"><?php echo esc_html( moku_floors_t( 's2_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mk-story__img"} -->
<figure class="wp-block-image size-full mk-story__img"><img src="<?php echo moku_floors_img( 'p18.webp' ); ?>" alt="<?php echo moku_floors_a( 'alt_p18' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-center","layout":{"type":"default"}} -->
<div class="wp-block-group mk-center"><!-- wp:buttons {"className":"mk-btns"} -->
<div class="wp-block-buttons mk-btns"><!-- wp:button {"className":"mk-pill"} -->
<div class="wp-block-button mk-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo moku_floors_url( '/visit/' ); ?>"><?php echo esc_html( moku_floors_t( 's2_cta' ) ); ?><svg class="mk-arr" viewBox="0 0 16 10" width="16" height="10" aria-hidden="true" focusable="false"><path d="M0 5h14M10 1l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
