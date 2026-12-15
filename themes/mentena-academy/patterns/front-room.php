<?php
/**
 * Title: Home: the room, full-bleed parallax band
 * Slug: mentena-academy/front-room
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed photograph with slow parallax and no text on it; the caption sits in the column below.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--room","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--room"><!-- wp:group {"className":"ma-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ma-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ma-band__fig"} -->
<figure class="wp-block-image size-full ma-band__fig"><img src="<?php echo mentena_academy_img( 'p07-studio-room.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-col","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col"><!-- wp:paragraph {"className":"ma-cap ma-cap--room"} -->
<p class="ma-cap ma-cap--room"><?php echo esc_html( mentena_academy_t( 'room_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
