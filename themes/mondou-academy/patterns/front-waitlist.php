<?php
/**
 * Title: Home: waitlist strip
 * Slug: mondou-academy/front-waitlist
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink strip: waitlist heading and note on the left, the shared newsletter form slot on the right (no reveal).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--ink mo-sec--wait","anchor":"waitlist","layout":{"type":"default"}} -->
<section id="waitlist" class="wp-block-group alignfull mo-sec mo-sec--ink mo-sec--wait"><!-- wp:group {"className":"mo-in mo-wait","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-wait"><!-- wp:group {"className":"mo-wait__l","layout":{"type":"default"}} -->
<div class="wp-block-group mo-wait__l"><!-- wp:heading {"level":3,"fontSize":"h3","className":"mo-h3 mo-h3--white"} -->
<h3 class="wp-block-heading mo-h3 mo-h3--white has-h3-font-size"><?php echo esc_html( mondou_academy_t( 'wait_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body mo-body--dark"} -->
<p class="mo-body mo-body--dark"><?php echo esc_html( mondou_academy_t( 'wait_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-wait__r","layout":{"type":"default"}} -->
<div class="wp-block-group mo-wait__r"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@mondou-academy.example',
	'label'   => mondou_academy_t( 'forms_email' ),
	'submit'  => mondou_academy_t( 'forms_subscribe' ),
	'notice'  => mondou_academy_t( 'forms_mail_notice' ),
	'subject' => mondou_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
