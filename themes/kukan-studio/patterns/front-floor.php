<?php
/**
 * Title: Home: before doors
 * Slug: kukan-studio/front-floor
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed floor photograph drifting behind a still violet quote card (parallax).
 */
?>
<!-- wp:group {"align":"full","className":"kk-floor sp-parallax","anchor":"floor","layout":{"type":"default"}} -->
<div id="floor" class="wp-block-group alignfull kk-floor sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-floor__fig"} -->
<figure class="wp-block-image size-full kk-floor__fig"><img src="<?php echo kukan_studio_img( 'floor-night.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"kk-in kk-floor__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-floor__in"><!-- wp:group {"className":"kk-quote","layout":{"type":"default"}} -->
<div class="wp-block-group kk-quote"><!-- wp:heading {"level":2,"className":"kk-quote__t"} -->
<h2 class="wp-block-heading kk-quote__t"><?php echo esc_html( kukan_studio_t( 'floor_q' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-quote__by"} -->
<p class="kk-quote__by"><?php echo esc_html( kukan_studio_t( 'floor_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
