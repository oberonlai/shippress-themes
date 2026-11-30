<?php
/**
 * Title: Home: request band
 * Slug: keikan-planning/front-request
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Closing band: heading, one sentence, the repeated request button and the email line.
 */
?>
<!-- wp:group {"className":"kp-sec kp-sec--col kp-sec--req","tagName":"section","align":"full","anchor":"request","layout":{"type":"default"}} -->
<section id="request" class="wp-block-group alignfull kp-sec kp-sec--col kp-sec--req"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'req_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'req_no' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'req_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'req_text' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kp-btn-wrap"} -->
<div class="wp-block-buttons kp-btn-wrap"><!-- wp:button {"className":"kp-btn"} -->
<div class="wp-block-button kp-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo keikan_planning_url( '/request/' ); ?>"><?php echo esc_html( keikan_planning_t( 'cta_request' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"kp-small kp-mail"} -->
<p class="kp-small kp-mail"><?php echo esc_html( keikan_planning_t( 'req_email_line' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
