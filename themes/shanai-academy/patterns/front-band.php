<?php
/**
 * Title: Home: parallax rehearsal band
 * Slug: shanai-academy/front-band
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-width photo band with a slow parallax and a white framed card docked bottom left.
 */
?>
<!-- wp:cover {"url":"<?php echo shanai_academy_img( 'band-townhall.webp' ); ?>","dimRatio":30,"overlayColor":"ink","isUserOverlayColor":true,"minHeight":72,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full","className":"sa-band sp-parallax","alt":"<?php echo shanai_academy_a( 'alt_p06' ); ?>"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left sa-band sp-parallax" style="min-height:72vh" id="room"><img class="wp-block-cover__image-background" alt="<?php echo shanai_academy_a( 'alt_p06' ); ?>" src="<?php echo shanai_academy_img( 'band-townhall.webp' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-30 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"sa-in sa-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-band__in"><!-- wp:group {"className":"sa-band__card","layout":{"type":"default"}} -->
<div class="wp-block-group sa-band__card"><!-- wp:paragraph {"className":"sa-eyebrow"} -->
<p class="sa-eyebrow"><?php echo esc_html( shanai_academy_t( 'band_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sa-h3"} -->
<h3 class="wp-block-heading sa-h3"><?php echo esc_html( shanai_academy_t( 'band_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'band_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --><!-- wp:group {"align":"full","className":"sa-band8","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sa-band8"></div>
<!-- /wp:group -->
