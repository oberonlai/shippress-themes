<?php
/**
 * Title: Inner: contact form slot
 * Slug: shako-training/inner-form-contact
 * Categories: shako-training
 * Keywords: contact, booking, form
 * Inserter: no
 * Description: Contact and place-request form slot; shows a Contact Form 7 or WPForms form when one exists, otherwise a mailto button.
 */
?>
<!-- wp:group {"className":"sh-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group sh-formbox"><?php
ob_start();
?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"sh-btn--straw"} -->
<div class="wp-block-button sh-btn--straw"><a class="wp-block-button__link wp-element-button" href="mailto:hello@shako-training.example?subject=<?php echo rawurlencode( shako_training_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( shako_training_t( 'forms_contact_btn' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$sh_fallback = ob_get_clean();
echo shippress_form_slot( array(
	'kind'     => 'contact',
	'fallback' => $sh_fallback,
	'email'    => 'hello@shako-training.example',
	'subject'  => shako_training_t( 'forms_contact_subject' ),
) ); ?></div>
<!-- /wp:group -->
