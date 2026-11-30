<?php
/**
 * Title: Home: full-bleed yard band with parallax
 * Slug: kuren-college/front-band
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: A full-width wide photograph of the yard that moves slowly against the page, with a caps caption in the container below it.
 */
?>
<!-- wp:group {"className":"kc-bandwrap","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-bandwrap"><!-- wp:group {"className":"kc-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kc-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-band__img"} -->
<figure class="wp-block-image size-full kc-band__img"><img src="<?php echo kuren_college_img( 'p07-yard-wide.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-in kc-band__cap","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-band__cap"><!-- wp:paragraph {"className":"kc-caption"} -->
<p class="kc-caption"><?php echo esc_html( kuren_college_t( 'band_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
