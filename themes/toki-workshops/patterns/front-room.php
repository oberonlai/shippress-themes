<?php
/**
 * Title: Home: the room, a parallax photo band
 * Slug: toki-workshops/front-room
 * Categories: toki-workshops
 * Keywords: workshop, landing
 * Viewport Width: 1440
 * Description: A full-bleed photograph that drifts slowly (parallax) with a night slab in front holding one sentence.
 */
?>
<!-- wp:group {"className":"tk-room sp-parallax","tagName":"section","align":"full","anchor":"room","layout":{"type":"default"}} -->
<section id="room" class="wp-block-group alignfull tk-room sp-parallax"><!-- wp:html -->
<figure class="tk-room__bg"><img src="<?php echo toki_workshops_img( 'p07.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p07' ); ?>" width="1567" height="664"/></figure>
<!-- /wp:html --><!-- wp:group {"className":"tk-room__fg","layout":{"type":"default"}} -->
<div class="wp-block-group tk-room__fg"><!-- wp:group {"className":"tk-room__slab","layout":{"type":"default"}} -->
<div class="wp-block-group tk-room__slab"><!-- wp:paragraph {"className":"tk-room__t"} -->
<p class="tk-room__t"><?php echo esc_html( toki_workshops_t( 'room_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
