<?php
/**
 * Title: Front: waitlist band
 * Slug: kimeru-academy/front-waitlist
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Sunflower-wash band: a one-line headline and the waitlist email form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"waitlist","className":"ki-sec ki-sec--wash ki-wait","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-sec--wash ki-wait" id="waitlist"><!-- wp:group {"className":"ki-in ki-in--1140 ki-split ki-split--57","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140 ki-split ki-split--57"><!-- wp:group {"className":"ki-wait__l","layout":{"type":"default"}} -->
<div class="wp-block-group ki-wait__l"><!-- wp:heading {"level":2,"fontSize":"large","className":"ki-wait__h"} -->
<h2 class="wp-block-heading ki-wait__h has-large-font-size"><?php echo esc_html( kimeru_academy_t( 'wait_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-wait__p"} -->
<p class="ki-wait__p"><?php echo esc_html( kimeru_academy_t( 'wait_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-wait__r ki-form","layout":{"type":"default"}} -->
<div class="wp-block-group ki-wait__r ki-form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'book@kimeru-academy.example',
	'label'   => kimeru_academy_t( 'forms_email' ),
	'submit'  => kimeru_academy_t( 'forms_subscribe' ),
	'notice'  => kimeru_academy_t( 'forms_mail_notice' ),
	'subject' => kimeru_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
