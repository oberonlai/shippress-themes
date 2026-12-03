<?php
/**
 * Title: Home: the room
 * Slug: hamon-studio/front-room
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: Full-width room photograph with a slow parallax and one caption row.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-room sp-parallax","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-room sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-room__img"} -->
<figure class="wp-block-image size-full hm-room__img"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/p12-room.webp' ) ); ?>" alt="<?php echo esc_attr( hamon_studio_t( 'alt_p12' ) ); ?>"/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-wrap hm-roomcap","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-wrap hm-roomcap"><!-- wp:paragraph {"className":"hm-roomcap__l"} -->
<p class="hm-roomcap__l"><?php echo esc_html( hamon_studio_t( 'room_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-roomcap__r"} -->
<p class="hm-roomcap__r"><?php echo esc_html( hamon_studio_t( 'room_r' ) ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
