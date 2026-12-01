<?php
/**
 * Title: Page: the Kurashi letter form
 * Slug: kurashi-clinic/page-newsletter
 * Categories: kurashi-clinic
 * Keywords: clinic, newsletter, form
 * Viewport Width: 1440
 * Inserter: no
 * Description: The newsletter form slot: an email field and submit that work without plugins (opens the email app, never claims a subscription).
 */
?>
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kurashi-clinic.example',
	'label'   => kurashi_clinic_t( 'forms_email' ),
	'submit'  => kurashi_clinic_t( 'forms_subscribe' ),
	'notice'  => kurashi_clinic_t( 'forms_mail_notice' ),
	'subject' => kurashi_clinic_t( 'forms_mail_subject' ),
) ); ?>
