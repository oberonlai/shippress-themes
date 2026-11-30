<?php
/**
 * Title: Front: what it costs
 * Slug: moku-floors/front-prices
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Seven price rows on a stone band with a worked example and two buttons.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mk-sec mk-prices","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mk-sec mk-prices"><!-- wp:group {"className":"mk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap"><!-- wp:group {"className":"mk-titlerow ","layout":{"type":"default"}} -->
<div class="wp-block-group mk-titlerow "><!-- wp:heading {"level":2,"className":"mk-title"} -->
<h2 class="wp-block-heading mk-title"><?php echo esc_html( moku_floors_t( 's8_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-sub"} -->
<p class="mk-sub"><?php echo esc_html( moku_floors_t( 's8_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="mk-tablewrap"><table class="mk-table mk-table--price"><thead><tr><th scope="col"><?php echo esc_html( moku_floors_t( 'th_item' ) ); ?></th><th scope="col"><?php echo esc_html( moku_floors_t( 'th_detail' ) ); ?></th><th scope="col" class="mk-t__price"><?php echo esc_html( moku_floors_t( 'th_price' ) ); ?></th></tr></thead><tbody><tr><th scope="row" class="mk-t__name"><?php echo esc_html( moku_floors_t( 'pr1_n' ) ); ?></th><td><span class="mk-th"><?php echo esc_html( moku_floors_t( 'th_detail' ) ); ?>: </span><?php echo esc_html( moku_floors_t( 'pr1_d' ) ); ?></td><td class="mk-t__price"><?php echo esc_html( moku_floors_t( 'pr1_p' ) ); ?></td></tr><tr><th scope="row" class="mk-t__name"><?php echo esc_html( moku_floors_t( 'pr2_n' ) ); ?></th><td><span class="mk-th"><?php echo esc_html( moku_floors_t( 'th_detail' ) ); ?>: </span><?php echo esc_html( moku_floors_t( 'pr2_d' ) ); ?></td><td class="mk-t__price"><?php echo esc_html( moku_floors_t( 'pr2_p' ) ); ?></td></tr><tr><th scope="row" class="mk-t__name"><?php echo esc_html( moku_floors_t( 'pr3_n' ) ); ?></th><td><span class="mk-th"><?php echo esc_html( moku_floors_t( 'th_detail' ) ); ?>: </span><?php echo esc_html( moku_floors_t( 'pr3_d' ) ); ?></td><td class="mk-t__price"><?php echo esc_html( moku_floors_t( 'pr3_p' ) ); ?></td></tr><tr><th scope="row" class="mk-t__name"><?php echo esc_html( moku_floors_t( 'pr4_n' ) ); ?></th><td><span class="mk-th"><?php echo esc_html( moku_floors_t( 'th_detail' ) ); ?>: </span><?php echo esc_html( moku_floors_t( 'pr4_d' ) ); ?></td><td class="mk-t__price"><?php echo esc_html( moku_floors_t( 'pr4_p' ) ); ?></td></tr><tr><th scope="row" class="mk-t__name"><?php echo esc_html( moku_floors_t( 'pr5_n' ) ); ?></th><td><span class="mk-th"><?php echo esc_html( moku_floors_t( 'th_detail' ) ); ?>: </span><?php echo esc_html( moku_floors_t( 'pr5_d' ) ); ?></td><td class="mk-t__price"><?php echo esc_html( moku_floors_t( 'pr5_p' ) ); ?></td></tr><tr><th scope="row" class="mk-t__name"><?php echo esc_html( moku_floors_t( 'pr6_n' ) ); ?></th><td><span class="mk-th"><?php echo esc_html( moku_floors_t( 'th_detail' ) ); ?>: </span><?php echo esc_html( moku_floors_t( 'pr6_d' ) ); ?></td><td class="mk-t__price"><?php echo esc_html( moku_floors_t( 'pr6_p' ) ); ?></td></tr><tr><th scope="row" class="mk-t__name"><?php echo esc_html( moku_floors_t( 'pr7_n' ) ); ?></th><td><span class="mk-th"><?php echo esc_html( moku_floors_t( 'th_detail' ) ); ?>: </span><?php echo esc_html( moku_floors_t( 'pr7_d' ) ); ?></td><td class="mk-t__price"><?php echo esc_html( moku_floors_t( 'pr7_p' ) ); ?></td></tr></tbody></table></div>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"mk-note"} -->
<p class="mk-note"><?php echo esc_html( moku_floors_t( 's8_note' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"mk-btns mk-btns--row"} -->
<div class="wp-block-buttons mk-btns mk-btns--row"><!-- wp:button {"className":"mk-pill mk-pill--fill"} -->
<div class="wp-block-button mk-pill mk-pill--fill"><a class="wp-block-button__link wp-element-button" href="<?php echo moku_floors_url( '/visit/#book' ); ?>"><?php echo esc_html( moku_floors_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"mk-pill"} -->
<div class="wp-block-button mk-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo moku_floors_url( '/prices/' ); ?>"><?php echo esc_html( moku_floors_t( 's8_cta' ) ); ?><svg class="mk-arr" viewBox="0 0 16 10" width="16" height="10" aria-hidden="true" focusable="false"><path d="M0 5h14M10 1l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
