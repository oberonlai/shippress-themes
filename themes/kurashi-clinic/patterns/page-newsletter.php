<?php
/**
 * Title: Page: the Kurashi letter
 * Slug: kurashi-clinic/page-newsletter
 * Categories: kurashi-clinic
 * Keywords: clinic, newsletter
 * Viewport Width: 1440
 * Inserter: no
 * Description: A short account of the monthly letter and the newsletter form slot (email field and submit, works without plugins).
 */
?>
<!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kurashi-clinic.example',
	'label'   => kurashi_clinic_t( 'forms_email' ),
	'submit'  => kurashi_clinic_t( 'forms_subscribe' ),
	'notice'  => kurashi_clinic_t( 'forms_mail_notice' ),
	'subject' => kurashi_clinic_t( 'forms_mail_subject' ),
) ); ?>
