<?php
/**
 * Title: Home: parallax photo band
 * Slug: naibu-forum/front-band
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-width 60vh photo band with a slow parallax drift; the quote card sits in front, not on the moving layer.
 */
?>
<!-- wp:cover {"url":"<?php echo naibu_forum_img( 'band-wall.webp' ); ?>","dimRatio":20,"overlayColor":"ground","isUserOverlayColor":true,"minHeight":60,"minHeightUnit":"vh","align":"full","className":"nf-band sp-parallax","alt":"<?php echo naibu_forum_a( 'alt_img09' ); ?>"} -->
<div class="wp-block-cover alignfull nf-band sp-parallax" style="min-height:60vh"><span aria-hidden="true" class="wp-block-cover__background has-ground-background-color has-background-dim-20 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo naibu_forum_a( 'alt_img09' ); ?>" src="<?php echo naibu_forum_img( 'band-wall.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-quote","layout":{"type":"default"}} -->
<div class="wp-block-group nf-quote"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'band_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-quote__q"} -->
<p class="nf-quote__q"><?php echo esc_html( naibu_forum_t( 'band_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-quote__by"} -->
<p class="nf-quote__by"><?php echo esc_html( naibu_forum_t( 'band_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
