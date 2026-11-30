<?php
/**
 * Title: Home: river band
 * Slug: ukifune-hotel/band
 * Categories: ukifune-hotel
 * Viewport Width: 1440
 * Description: Full-bleed night photograph of the three boats that drifts slowly, with a one-line news-style caption below it.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"uk-bandwrap","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull uk-bandwrap"><!-- wp:group {"align":"full","className":"uk-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull uk-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo ukifune_hotel_img( 'p16-night-boats.webp' ); ?>" alt="<?php echo esc_attr( ukifune_hotel_t( 'alt_p16' ) ); ?>"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-box uk-box--1000 uk-bandcap","layout":{"type":"default"}} -->
<div class="wp-block-group uk-box uk-box--1000 uk-bandcap"><!-- wp:html -->
<p class="uk-news uk-news--cap"><em class="uk-news__d"><?php echo esc_html( ukifune_hotel_t( 'band_d' ) ); ?></em><span class="uk-chip"><?php echo esc_html( ukifune_hotel_t( 'band_c' ) ); ?></span><span class="uk-news__t"><?php echo esc_html( ukifune_hotel_t( 'band_t' ) ); ?></span></p>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
