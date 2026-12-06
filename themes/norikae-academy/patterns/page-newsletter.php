<?php
/**
 * Title: Page: waitlist
 * Slug: norikae-academy/page-newsletter
 * Categories: norikae-academy
 * Viewport Width: 1440
 * Description: Waitlist page with the standalone newsletter form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"na-sec na-sec--wait","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull na-sec na-sec--wait"><!-- wp:group {"className":"na-in","layout":{"type":"default"}} -->
<div class="wp-block-group na-in"><!-- wp:paragraph {"className":"na-pill"} -->
<p class="na-pill">Waitlist</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"na-h2"} -->
<h1 class="wp-block-heading na-h2">Join the waitlist for Cohort 08.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"na-body"} -->
<p class="na-body">Cohort 08 starts on Tuesday 9 March 2027. Leave your email address to hear when seats open, and to receive the monthly Handover Notes letter, sent on the first Tuesday.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"na-formpanel","layout":{"type":"default"}} -->
<div class="wp-block-group na-formpanel"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@norikae-academy.example',
	'label'   => norikae_academy_t( 'forms_email' ),
	'submit'  => norikae_academy_t( 'forms_subscribe' ),
	'notice'  => norikae_academy_t( 'forms_mail_notice' ),
	'subject' => norikae_academy_t( 'forms_mail_subject' ),
) ); ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
