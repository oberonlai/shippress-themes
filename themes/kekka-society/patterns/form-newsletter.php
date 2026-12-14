<?php
/**
 * Title: Form: newsletter
 * Slug: kekka-society/form-newsletter
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Newsletter slot: MailPoet or Mailchimp for WP when present, otherwise an email field that opens the mail app.
 */
?>
<!-- wp:html -->
<div class="kk-form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kekka-society.example',
	'label'   => kekka_society_t( 'forms_email' ),
	'submit'  => kekka_society_t( 'forms_subscribe' ),
	'notice'  => kekka_society_t( 'forms_mail_notice' ),
	'subject' => kekka_society_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:html -->
