<?php
/**
 * Title: Front: studio at nine, full-bleed band
 * Slug: koeage-academy/front-room
 * Categories: koeage-academy
 * Keywords: front page, photo
 * Viewport Width: 1440
 * Inserter: no
 * Description: Full-bleed photograph of the empty studio that drifts slowly against the page as you scroll, with a caption line under it.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-room","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-room"><!-- wp:group {"className":"sp-parallax ka-room__band","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax ka-room__band"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo koeage_academy_img( 'r1.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_r1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:paragraph {"className":"ka-room__cap"} -->
<p class="ka-room__cap"><?php echo esc_html( koeage_academy_t( 'room_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
