<?php
/**
 * Title: Form: Field Notes panel
 * Slug: shikai-clinic/form-newsletter
 * Categories: shikai-clinic
 * Keywords: eye clinic, form, first visit
 * Viewport Width: 1440
 * Description: A mist panel with a short note and the newsletter form slot (an email field and a button even without a plugin).
 */
?>
<!-- wp:group {"className":"sk-letter sk-letter--page","layout":{"type":"default"}} -->
<div class="wp-block-group sk-letter sk-letter--page"><!-- wp:group {"className":"sk-letter__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-letter__text"><!-- wp:heading {"level":2,"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( shikai_clinic_t( 'ln_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shikai_clinic_t( 'ln_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-letter__form sk-nl","layout":{"type":"default"}} -->
<div class="wp-block-group sk-letter__form sk-nl"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shikai-clinic.example',
	'label'   => shikai_clinic_t( 'forms_email' ),
	'submit'  => shikai_clinic_t( 'forms_subscribe' ),
	'notice'  => shikai_clinic_t( 'forms_mail_notice' ),
	'subject' => shikai_clinic_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
