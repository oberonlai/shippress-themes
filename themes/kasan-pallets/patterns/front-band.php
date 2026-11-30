<?php
/**
 * Title: Home: framed parallax band with boxed labels
 * Slug: kasan-pallets/front-band
 * Categories: kasan-pallets
 * Keywords: pallet pool, depot, landing
 * Viewport Width: 1440
 * Description: A 1240 x 420 photograph band inset at the container width with a slow parallax and two white boxed labels, and a short paragraph and pill under it.
 */
?>
<!-- wp:group {"className":"kp-sec kp-sec--band","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-sec--band"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-band","layout":{"type":"default"}} -->
<div class="wp-block-group kp-band"><!-- wp:group {"className":"kp-band__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kp-band__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-band__img"} -->
<figure class="wp-block-image size-full kp-band__img"><img src="<?php echo kasan_pallets_img( 'p13-trailer.webp' ); ?>" alt="<?php echo kasan_pallets_a( 'alt_p13' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-band__labels","layout":{"type":"default"}} -->
<div class="wp-block-group kp-band__labels"><!-- wp:paragraph {"className":"kp-band__small"} -->
<p class="kp-band__small"><?php echo esc_html( kasan_pallets_t( 'band_small' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-band__big"} -->
<p class="kp-band__big"><?php echo esc_html( kasan_pallets_t( 'band_big' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-band__foot","layout":{"type":"default"}} -->
<div class="wp-block-group kp-band__foot"><!-- wp:paragraph {"className":"kp-p"} -->
<p class="kp-p"><?php echo esc_html( kasan_pallets_t( 'band_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-pill"} -->
<p class="kp-pill"><a href="<?php echo kasan_pallets_url( '/depots/' ); ?>"><span class="kp-pill__t"><?php echo esc_html( kasan_pallets_t( 'band_cta' ) ); ?></span><span class="kp-pill__c" aria-hidden="true"></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
