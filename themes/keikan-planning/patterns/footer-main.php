<?php
/**
 * Title: Footer: wisteria grey band
 * Slug: keikan-planning/footer-main
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Inserter: no
 * Description: Address and hours, page links and the letter signup with a newsletter form slot, on the brand ground; half-disc back to top.
 */
?>
<!-- wp:group {"className":"kp-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kp-footer"><!-- wp:group {"className":"kp-in kp-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in kp-footer__grid"><!-- wp:group {"className":"kp-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-footer__col"><!-- wp:heading {"level":3,"className":"kp-footer__h"} -->
<h3 class="wp-block-heading kp-footer__h"><?php echo esc_html( keikan_planning_t( 'f_addr_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><?php echo esc_html( keikan_planning_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><?php echo esc_html( keikan_planning_t( 'f_phone' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><a href="mailto:requests@keikanplanning.example"><?php echo esc_html( keikan_planning_t( 'f_email' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><?php echo esc_html( keikan_planning_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-footer__col"><!-- wp:heading {"level":3,"className":"kp-footer__h"} -->
<h3 class="wp-block-heading kp-footer__h"><?php echo esc_html( keikan_planning_t( 'f_pages_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo keikan_planning_url( '/about/' ); ?>"><?php echo esc_html( keikan_planning_t( 'f_about' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo keikan_planning_url( '/pre-application-note/' ); ?>"><?php echo esc_html( keikan_planning_t( 'f_note' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo keikan_planning_url( '/fees/' ); ?>"><?php echo esc_html( keikan_planning_t( 'f_fees' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo keikan_planning_url( '/field-notes/' ); ?>"><?php echo esc_html( keikan_planning_t( 'f_field' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo keikan_planning_url( '/request/' ); ?>"><?php echo esc_html( keikan_planning_t( 'f_request' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo keikan_planning_url( '/newsletter/' ); ?>"><?php echo esc_html( keikan_planning_t( 'f_letter' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-footer__col kp-dark","layout":{"type":"default"}} -->
<div class="wp-block-group kp-footer__col kp-dark"><!-- wp:heading {"level":3,"className":"kp-footer__h"} -->
<h3 class="wp-block-heading kp-footer__h"><?php echo esc_html( keikan_planning_t( 'f_letter_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><?php echo esc_html( keikan_planning_t( 'f_letter_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'requests@keikanplanning.example', 'label' => keikan_planning_t( 'forms_email' ), 'submit' => keikan_planning_t( 'forms_subscribe' ), 'notice' => keikan_planning_t( 'forms_mail_notice' ), 'subject' => keikan_planning_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-in kp-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in kp-footer__bar"><!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><a href="<?php echo keikan_planning_url( '/privacy/' ); ?>"><?php echo esc_html( keikan_planning_t( 'f_privacy' ) ); ?></a> · <a href="<?php echo keikan_planning_url( '/terms/' ); ?>"><?php echo esc_html( keikan_planning_t( 'f_terms' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><?php echo esc_html( keikan_planning_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<a class="kp-top" href="#top" aria-label="<?php echo keikan_planning_a( 'f_top' ); ?>"><span aria-hidden="true"></span></a>
<!-- /wp:html --></div>
<!-- /wp:group -->
