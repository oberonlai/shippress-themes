<?php
/**
 * Title: Home: fees table
 * Slug: keikan-planning/front-fees
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Pale band with the five-line fees table on white, a footnote and the repeated request button.
 */
?>
<!-- wp:group {"className":"kp-sec kp-sec--pale","tagName":"section","align":"full","anchor":"fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull kp-sec kp-sec--pale"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-row","layout":{"type":"default"}} -->
<div class="wp-block-group kp-row"><!-- wp:group {"className":"kp-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group kp-row__t"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fees_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'fees_no' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'fees_h2' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:table {"className":"kp-fees","hasFixedLayout":true} -->
<figure class="wp-block-table kp-fees"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( keikan_planning_t( 'fees_th_service' ) ); ?></th><th><?php echo esc_html( keikan_planning_t( 'fees_th_price' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( keikan_planning_t( 'fee1_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keikan_planning_t( 'fee2_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keikan_planning_t( 'fee3_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keikan_planning_t( 'fee4_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keikan_planning_t( 'fee5_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee5_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"kp-small kp-foot"} -->
<p class="kp-small kp-foot"><?php echo esc_html( keikan_planning_t( 'fees_foot' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kp-btn-wrap"} -->
<div class="wp-block-buttons kp-btn-wrap"><!-- wp:button {"className":"kp-btn"} -->
<div class="wp-block-button kp-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo keikan_planning_url( '/request/' ); ?>"><?php echo esc_html( keikan_planning_t( 'cta_request' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
