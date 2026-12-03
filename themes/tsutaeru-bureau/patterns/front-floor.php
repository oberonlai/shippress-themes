<?php
/**
 * Title: Home: full-bleed floor photograph with a caption card
 * Slug: tsutaeru-bureau/front-floor
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Full-width factory-floor photograph that moves slowly against the page (parallax), with a static white caption card at the lower left.
 */
?>
<!-- wp:group {"className":"tb-floor sp-parallax","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-floor sp-parallax">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tsutaeru_bureau_img( 'h13-floor.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h13' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-floor__card","layout":{"type":"default"}} -->
<div class="wp-block-group tb-floor__card">
<!-- wp:paragraph {"className":"tb-label"} -->
<p class="tb-label"><?php echo esc_html( tsutaeru_bureau_t( 'fl_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-floor__p"} -->
<p class="tb-floor__p"><?php echo esc_html( tsutaeru_bureau_t( 'fl_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
