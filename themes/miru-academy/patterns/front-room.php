<?php
/**
 * Title: Home: the Saturday table, parallax photo
 * Slug: miru-academy/front-room
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Home: the Saturday table, parallax photo
 */
?>
<!-- wp:cover {"url":"<?php echo miru_academy_img( 'img-08.webp' ); ?>","dimRatio":0,"minHeight":620,"minHeightUnit":"px","isDark":false,"align":"full","className":"mi-room sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-light mi-room sp-parallax" style="min-height:620px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo miru_academy_a( 'alt_img08' ); ?>" src="<?php echo miru_academy_img( 'img-08.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"mi-wrap mi-room__wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap mi-room__wrap"><!-- wp:group {"className":"mi-room__card","layout":{"type":"default"}} -->
<div class="wp-block-group mi-room__card"><!-- wp:heading {"className":"mi-room__h"} -->
<h2 class="wp-block-heading mi-room__h"><?php echo esc_html( miru_academy_t( 'room_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-room__p"} -->
<p class="mi-room__p"><?php echo esc_html( miru_academy_t( 'room_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
