<?php
/**
 * Title: Header: split bar with anchors, centred wordmark and one pill
 * Slug: mitsuba-cargo/header-main
 * Categories: mitsuba-cargo
 * Keywords: cargo bike, header, navigation
 * Viewport Width: 1440
 * Inserter: no
 * Description: A 64px white bar: the one menu of page anchors on the left, the wordmark in the centre and the Reserve a bike pill on the right.
 */
?>
<!-- wp:group {"className":"mc-bar-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mc-bar-wrap"><!-- wp:group {"className":"mc-hbar","layout":{"type":"default"}} -->
<div class="wp-block-group mc-hbar"><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"base","overlayTextColor":"ink","className":"mc-nav","layout":{"type":"flex","orientation":"horizontal"}} /-->

<!-- wp:html -->
<a class="mc-brand" href="<?php echo mitsuba_cargo_url( '/' ); ?>" aria-label="<?php echo mitsuba_cargo_a( 'home_label' ); ?>"><span class="mc-brand__name"><?php echo esc_html( mitsuba_cargo_t( 'wm_name' ) ); ?></span></a>
<!-- /wp:html -->

<!-- wp:buttons {"className":"mc-pills"} -->
<div class="wp-block-buttons mc-pills"><!-- wp:button {"className":"mc-pill"} -->
<div class="wp-block-button mc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo mitsuba_cargo_url( '/reserve/' ); ?>"><span class="mc-pill__a"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span><span class="mc-pill__b" aria-hidden="true"><?php echo esc_html( mitsuba_cargo_t( 'cta_reserve' ) ); ?></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
