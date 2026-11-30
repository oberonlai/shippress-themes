<?php
/**
 * Title: Home: the long table (parallax band)
 * Slug: keisan-actuaries/front-room
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, parallax
 * Viewport Width: 1440
 * Description: Full-width parallax cover of the long-table room with a white card and a short quote from the principal actuary.
 */
?>
<!-- wp:cover {"url":"<?php echo keisan_actuaries_img( 'long-table-room.webp' ); ?>","dimRatio":0,"minHeight":520,"isDark":false,"anchor":"room","className":"kz-room sp-parallax","layout":{"type":"default"}} -->
<div id="room" class="wp-block-cover is-light kz-room sp-parallax" style="min-height:520px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( keisan_actuaries_t( 'alt_room' ) ); ?>" src="<?php echo keisan_actuaries_img( 'long-table-room.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"kz-room__card","layout":{"type":"default"}} -->
<div class="wp-block-group kz-room__card"><!-- wp:heading {"level":2,"className":"kz-room__h"} -->
<h2 class="wp-block-heading kz-room__h"><?php echo esc_html( keisan_actuaries_t( 'room_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-room__q"} -->
<p class="kz-room__q"><?php echo esc_html( keisan_actuaries_t( 'room_q' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-room__by"} -->
<p class="kz-room__by"><?php echo esc_html( keisan_actuaries_t( 'room_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
