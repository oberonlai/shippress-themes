<?php
/**
 * Title: Band: the quiet room
 * Slug: shikai-clinic/front-band
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Description: A full-bleed photograph of the quiet room that drifts slowly as you scroll, with a caption below.
 */
?>
<!-- wp:group {"className":"sk-bandwrap","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-bandwrap"><!-- wp:group {"className":"sk-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-band sp-parallax"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-band__img"} -->
<figure class="wp-block-image size-large sk-band__img"><img src="<?php echo shikai_clinic_img( 'p12-quiet-room-wide.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p12' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-box","layout":{"type":"default"}} -->
<div class="wp-block-group sk-box"><!-- wp:paragraph {"className":"sk-band__cap"} -->
<p class="sk-band__cap"><?php echo esc_html( shikai_clinic_t( 'band_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
