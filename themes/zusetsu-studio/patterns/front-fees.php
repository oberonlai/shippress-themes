<?php
/**
 * Title: Home: priced per figure (fee table)
 * Slug: zusetsu-studio/front-fees
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Label, heading and note on the left; a six-row fee table and a cobalt call to action on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--fees","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--fees"><!-- wp:group {"className":"zs-in zs-split zs-split--fees","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in zs-split zs-split--fees"><!-- wp:group {"className":"zs-fees__l","layout":{"type":"default"}} -->
<div class="wp-block-group zs-fees__l"><!-- wp:paragraph {"className":"zs-label"} -->
<p class="zs-label"><?php echo esc_html( zusetsu_studio_t( 'fee_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"xx-large","className":"zs-h2"} -->
<h2 class="wp-block-heading zs-h2 has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'fee_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-note"} -->
<p class="zs-note"><?php echo esc_html( zusetsu_studio_t( 'fee_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-fees__r","layout":{"type":"default"}} -->
<div class="wp-block-group zs-fees__r"><!-- wp:html -->
<table class="zs-fees"><thead><tr><th scope="col"><?php echo esc_html( zusetsu_studio_t( 'fee_h_item' ) ); ?></th><th scope="col"><?php echo esc_html( zusetsu_studio_t( 'fee_h_scope' ) ); ?></th><th scope="col"><?php echo esc_html( zusetsu_studio_t( 'fee_h_price' ) ); ?></th></tr></thead><tbody><tr><th scope="row"><?php echo esc_html( zusetsu_studio_t( 'fee_i1' ) ); ?></th><td><?php echo esc_html( zusetsu_studio_t( 'fee_s1' ) ); ?></td><td class="zs-fees__p">€380</td></tr><tr><th scope="row"><?php echo esc_html( zusetsu_studio_t( 'fee_i2' ) ); ?></th><td><?php echo esc_html( zusetsu_studio_t( 'fee_s2' ) ); ?></td><td class="zs-fees__p">€1,150</td></tr><tr><th scope="row"><?php echo esc_html( zusetsu_studio_t( 'fee_i3' ) ); ?></th><td><?php echo esc_html( zusetsu_studio_t( 'fee_s3' ) ); ?></td><td class="zs-fees__p">€720</td></tr><tr><th scope="row"><?php echo esc_html( zusetsu_studio_t( 'fee_i4' ) ); ?></th><td><?php echo esc_html( zusetsu_studio_t( 'fee_s4' ) ); ?></td><td class="zs-fees__p">€1,600</td></tr><tr><th scope="row"><?php echo esc_html( zusetsu_studio_t( 'fee_i5' ) ); ?></th><td><?php echo esc_html( zusetsu_studio_t( 'fee_s5' ) ); ?></td><td class="zs-fees__p">€2,400</td></tr><tr><th scope="row"><?php echo esc_html( zusetsu_studio_t( 'fee_i6' ) ); ?></th><td><?php echo esc_html( zusetsu_studio_t( 'fee_s6' ) ); ?></td><td class="zs-fees__p">€65</td></tr></tbody></table>
<!-- /wp:html --><!-- wp:buttons {"className":"zs-btns"} -->
<div class="wp-block-buttons zs-btns"><!-- wp:button {"className":"zs-btn zs-btn--cobalt zs-btn--arrow"} -->
<div class="wp-block-button zs-btn zs-btn--cobalt zs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( zusetsu_studio_t( 'cta_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
