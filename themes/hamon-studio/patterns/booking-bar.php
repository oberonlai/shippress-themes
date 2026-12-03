<?php
/**
 * Title: Booking bar
 * Slug: hamon-studio/booking-bar
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: Three sitting lengths with prices and one amber request cell.
 */
?>
<!-- wp:group {"align":"full","className":"hm-bar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hm-bar"><!-- wp:group {"className":"hm-bar__cell","layout":{"type":"default"}} -->
<div class="wp-block-group hm-bar__cell"><!-- wp:paragraph {"className":"hm-bar__label"} -->
<p class="hm-bar__label"><?php echo esc_html( hamon_studio_t( 'bar_short' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-bar__value"} -->
<p class="hm-bar__value"><?php echo esc_html( hamon_studio_t( 'bar_short_v' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-bar__line"} -->
<p class="hm-bar__line"><?php echo esc_html( hamon_studio_t( 'bar_short_n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-bar__cell","layout":{"type":"default"}} -->
<div class="wp-block-group hm-bar__cell"><!-- wp:paragraph {"className":"hm-bar__label"} -->
<p class="hm-bar__label"><?php echo esc_html( hamon_studio_t( 'bar_half' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-bar__value"} -->
<p class="hm-bar__value"><?php echo esc_html( hamon_studio_t( 'bar_half_v' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-bar__line"} -->
<p class="hm-bar__line"><?php echo esc_html( hamon_studio_t( 'bar_half_n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-bar__cell","layout":{"type":"default"}} -->
<div class="wp-block-group hm-bar__cell"><!-- wp:paragraph {"className":"hm-bar__label"} -->
<p class="hm-bar__label"><?php echo esc_html( hamon_studio_t( 'bar_team' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-bar__value"} -->
<p class="hm-bar__value"><?php echo esc_html( hamon_studio_t( 'bar_team_v' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-bar__line"} -->
<p class="hm-bar__line"><?php echo esc_html( hamon_studio_t( 'bar_team_n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-bar__cell hm-bar__cell--go","layout":{"type":"default"}} -->
<div class="wp-block-group hm-bar__cell hm-bar__cell--go"><!-- wp:paragraph {"className":"hm-bar__label"} -->
<p class="hm-bar__label"><?php echo esc_html( hamon_studio_t( 'bar_go_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-bar__value"} -->
<p class="hm-bar__value"><a href="/request-a-date/"><?php echo esc_html( hamon_studio_t( 'bar_go' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-bar__line"} -->
<p class="hm-bar__line"><?php echo esc_html( hamon_studio_t( 'bar_go_n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
