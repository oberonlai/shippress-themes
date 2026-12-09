<?php
/**
 * Title: Home: parallax band with quote card
 * Slug: mondou-academy/front-band
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed corridor photograph as a Cover background drifting slower than the page (sp-parallax), with a solid ink quote card on the left.
 */
?>
<!-- wp:cover {"url":"<?php echo mondou_academy_img( 'img-07.webp' ); ?>","dimRatio":0,"minHeight":70,"minHeightUnit":"vh","contentPosition":"center left","isDark":true,"align":"full","className":"mo-band sp-parallax","alt":"<?php echo mondou_academy_a( 'alt_img07' ); ?>"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-center-left mo-band sp-parallax" style="min-height:70vh"><img class="wp-block-cover__image-background" alt="<?php echo mondou_academy_a( 'alt_img07' ); ?>" src="<?php echo mondou_academy_img( 'img-07.webp' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"mo-in mo-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-band__in"><!-- wp:group {"className":"mo-quote","layout":{"type":"default"}} -->
<div class="wp-block-group mo-quote"><!-- wp:paragraph {"className":"mo-cap mo-quote__l"} -->
<p class="mo-cap mo-quote__l"><?php echo esc_html( mondou_academy_t( 'band_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-quote__t"} -->
<p class="mo-quote__t"><?php echo esc_html( mondou_academy_t( 'band_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-quote__c"} -->
<p class="mo-quote__c"><?php echo esc_html( mondou_academy_t( 'band_c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
