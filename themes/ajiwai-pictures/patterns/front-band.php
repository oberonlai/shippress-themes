<?php
/**
 * Title: Front: the window band
 * Slug: ajiwai-pictures/front-band
 * Categories: ajiwai-pictures
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed window photograph in slow parallax with the plate caption and a chef quote underneath.
 */
?>
<!-- wp:group {"className":"aj-bandsec","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull aj-bandsec"><!-- wp:group {"className":"aj-band sp-parallax","layout":{"type":"default"},"align":"full"} -->
<div class="wp-block-group alignfull aj-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo ajiwai_pictures_img( 'img-04-empty-room.webp' ); ?>" alt="<?php echo esc_attr( ajiwai_pictures_t( 'a4fcf8c5b' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-wrap aj-band__under","layout":{"type":"default"}} -->
<div class="wp-block-group aj-wrap aj-band__under"><!-- wp:paragraph {"className":"aj-cap"} -->
<p class="aj-cap"><strong><?php echo wp_kses_post( ajiwai_pictures_t( 'ka5f20191' ) ); ?></strong> <?php echo wp_kses_post( ajiwai_pictures_t( 'k42b27a7c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:quote {"className":"aj-quote"} -->
<blockquote class="wp-block-quote aj-quote"><!-- wp:paragraph -->
<p><?php echo wp_kses_post( ajiwai_pictures_t( 'kde90a1f2' ) ); ?></p>
<!-- /wp:paragraph --><cite><?php echo wp_kses_post( ajiwai_pictures_t( 'k99f16f84' ) ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
