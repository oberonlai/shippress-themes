<?php
/**
 * Title: Home: Thursday review parallax band
 * Slug: kasetsu-cohort/front-band
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-width photograph with a slow parallax drift and a white rounded card docked left: amber chip, headline, two sentences and a link.
 */
?>
<!-- wp:cover {"url":"<?php echo kasetsu_cohort_img( 'band-review.webp' ); ?>","dimRatio":20,"overlayColor":"navy","isUserOverlayColor":true,"minHeight":72,"minHeightUnit":"vh","contentPosition":"center left","align":"full","className":"kc-band sp-parallax","alt":"<?php echo kasetsu_cohort_a( 'alt_p10' ); ?>"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-center-left kc-band sp-parallax" style="min-height:72vh" id="review"><img class="wp-block-cover__image-background" alt="<?php echo kasetsu_cohort_a( 'alt_p10' ); ?>" src="<?php echo kasetsu_cohort_img( 'band-review.webp' ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-navy-background-color has-background-dim-20 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"kc-in kc-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-band__in"><!-- wp:group {"className":"kc-band__card","layout":{"type":"default"}} -->
<div class="wp-block-group kc-band__card"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'band_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"display-s","className":"kc-h3 kc-band__h"} -->
<h3 class="wp-block-heading kc-h3 kc-band__h has-display-s-font-size"><?php echo esc_html( kasetsu_cohort_t( 'band_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-band__p"} -->
<p class="kc-band__p"><?php echo esc_html( kasetsu_cohort_t( 'band_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/formats/"><?php echo esc_html( kasetsu_cohort_t( 'band_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
