<?php
/**
 * Title: Journal head: plain header
 * Slug: mitsuba-cargo/list-journal-head
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Journal head: plain header
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mc-hero mc-ihead mc-ihead--plain","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mc-hero mc-ihead mc-ihead--plain"><!-- wp:group {"className":"mc-in","layout":{"type":"default"}} -->
<div class="wp-block-group mc-in"><!-- wp:group {"className":"mc-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__text"><!-- wp:heading {"level":1,"className":"mc-h1 mc-h1--page mc-fade"} -->
<h1 class="wp-block-heading mc-h1 mc-h1--page mc-fade"><?php echo esc_html( mitsuba_cargo_t( 'jn_title' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-caps mc-fade mc-fade--2"} -->
<p class="mc-caps mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'jn_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mc-lead mc-fade mc-fade--2"} -->
<p class="mc-lead mc-fade mc-fade--2"><?php echo esc_html( mitsuba_cargo_t( 'jn_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mc-hero__act mc-fade mc-fade--3","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hero__act mc-fade mc-fade--3"><!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo mitsuba_cargo_url( '/reserve/' ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
