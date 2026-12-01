<?php
/**
 * Title: Home: write to the front desk and the Kurashi letter
 * Slug: kurashi-clinic/front-letter
 * Categories: kurashi-clinic
 * Keywords: clinic, contact, newsletter
 * Viewport Width: 1440
 * Description: A pale band split by a hairline: how to write, call or come by with a mailto button, and the monthly letter with a newsletter form slot (email field and submit, works without plugins).
 */
?>
<!-- wp:group {"className":"kc-letter","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-letter"><!-- wp:group {"className":"kc-letter__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-letter__in"><!-- wp:group {"className":"kc-letter__a","layout":{"type":"default"}} -->
<div class="wp-block-group kc-letter__a"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( kurashi_clinic_t( 'wl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'wl_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kurashi-clinic.example"><?php echo esc_html( kurashi_clinic_t( 'wl_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-letter__b","layout":{"type":"default"}} -->
<div class="wp-block-group kc-letter__b"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html( kurashi_clinic_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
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
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
