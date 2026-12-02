<?php
/**
 * Title: Band two: Back before opening
 * Slug: mitsuba-cargo/front-band2
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, launch, landing
 * Viewport Width: 1440
 * Description: A full-bleed photograph band with a bottom scrim, parallax on the photograph, a heavy headline bottom-left, a caps line and the pill.
 */
?>
<!-- wp:cover {"url":"<?php echo mitsuba_cargo_img( 'band-ride-street.webp' ); ?>","dimRatio":0,"minHeight":742,"minHeightUnit":"px","contentPosition":"bottom left","isDark":true,"align":"full","className":"mc-band mc-band--two sp-parallax"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left mc-band mc-band--two sp-parallax" style="min-height:742px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo mitsuba_cargo_a( 'alt_band2' ); ?>" src="<?php echo mitsuba_cargo_img( 'band-ride-street.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"mc-band__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mc-band__text sp-reveal sp-reveal--up"><!-- wp:heading {"className":"mc-band__h"} -->
<h2 class="wp-block-heading mc-band__h"><?php echo esc_html( mitsuba_cargo_t( 'band2_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mc-band__caps"} -->
<p class="mc-band__caps"><?php echo esc_html( mitsuba_cargo_t( 'band2_caps' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill mc-pill--light"} -->
<div class="wp-block-button mc-pill mc-pill--light"><a class="wp-block-button__link wp-element-button" href="#reserve"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
