<?php
/**
 * Title: Inner: contact form slot
 * Slug: keisan-actuaries/inner-form-contact
 * Categories: keisan-actuaries
 * Keywords: contact, request, form
 * Inserter: no
 * Description: Request form slot; shows a Contact Form 7 or WPForms form when one exists, otherwise a mailto button.
 */
?>
<!-- wp:group {"className":"kz-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group kz-formbox"><?php
ob_start();
?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"kz-btn"} -->
<div class="wp-block-button kz-btn"><a class="wp-block-button__link wp-element-button" href="mailto:hello@keisan-actuaries.example?subject=<?php echo rawurlencode( keisan_actuaries_t( 'contact_subject' ) ); ?>"><?php echo esc_html( keisan_actuaries_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$kz_fallback = ob_get_clean();
echo shippress_form_slot( array(
	'kind'     => 'contact',
	'fallback' => $kz_fallback,
	'email'    => 'hello@keisan-actuaries.example',
	'subject'  => keisan_actuaries_t( 'contact_subject' ),
) ); ?></div>
<!-- /wp:group -->
