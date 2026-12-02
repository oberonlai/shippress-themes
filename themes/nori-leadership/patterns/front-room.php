<?php
/**
 * Title: Home: the room, full-bleed photo
 * Slug: nori-leadership/front-room
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Home: parallax cover photo with chip pair and caption
 */
?>
<!-- wp:cover {"url":"<?php echo nori_leadership_img( 'img-07.webp' ); ?>","dimRatio":10,"overlayColor":"ink","minHeight":560,"minHeightUnit":"px","contentPosition":"bottom left","align":"full","className":"nl-room sp-parallax"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left nl-room sp-parallax" style="min-height:560px"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-10 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo nori_leadership_a( 'alt_img07' ); ?>" src="<?php echo nori_leadership_img( 'img-07.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"nl-wrap nl-room__in","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap nl-room__in"><!-- wp:group {"className":"nl-chips nl-chips--room","layout":{"type":"default"}} -->
<div class="wp-block-group nl-chips nl-chips--room"><!-- wp:paragraph {"className":"nl-chip nl-chip--pale"} -->
<p class="nl-chip nl-chip--pale"><?php echo esc_html( nori_leadership_t( 'room_c1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-chip nl-chip--ink"} -->
<p class="nl-chip nl-chip--ink"><?php echo esc_html( nori_leadership_t( 'room_c2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-room__cap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-room__cap"><!-- wp:paragraph {"className":"nl-room__p"} -->
<p class="nl-room__p"><?php echo esc_html( nori_leadership_t( 'room_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
