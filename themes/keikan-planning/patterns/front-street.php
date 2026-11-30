<?php
/**
 * Title: Home: parallax street band
 * Slug: keikan-planning/front-street
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Full-width street photograph that drifts slower than the page, with a white caption box docked bottom-left.
 */
?>
<!-- wp:group {"className":"kp-band sp-parallax","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kp-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-band__photo"} -->
<figure class="wp-block-image size-full kp-band__photo"><img src="<?php echo keikan_planning_img( 'p05-street-wide.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p05' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"kp-band__cap","layout":{"type":"default"}} -->
<div class="wp-block-group kp-band__cap"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'street_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'street_meta' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-band__text"} -->
<p class="kp-band__text"><?php echo esc_html( keikan_planning_t( 'street_text' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-chev"} -->
<p class="kp-chev"><a href="#process"><span class="kp-chev__t"><?php echo esc_html( keikan_planning_t( 'street_link' ) ); ?></span><span class="kp-chev__c" aria-hidden="true"></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
