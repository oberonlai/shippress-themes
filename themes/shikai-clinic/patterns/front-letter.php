<?php
/**
 * Title: Field Notes: newsletter panel
 * Slug: shikai-clinic/front-letter
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Description: A mist panel with a short note about Field Notes and the newsletter form.
 */
?>
<!-- wp:group {"className":"sk-sec sk-sec--letter","tagName":"section","align":"full","anchor":"letter","layout":{"type":"default"}} -->
<section id="letter" class="wp-block-group alignfull sk-sec sk-sec--letter"><!-- wp:group {"className":"sk-box","layout":{"type":"default"}} -->
<div class="wp-block-group sk-box"><!-- wp:group {"className":"sk-letter","layout":{"type":"default"}} -->
<div class="wp-block-group sk-letter"><!-- wp:group {"className":"sk-letter__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-letter__text"><!-- wp:heading {"level":2,"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( shikai_clinic_t( 'ln_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":""} -->
<p class=""><?php echo esc_html( shikai_clinic_t( 'ln_p' ) ); ?></p>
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
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
