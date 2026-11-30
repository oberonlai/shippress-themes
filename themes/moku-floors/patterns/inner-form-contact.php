<?php
/**
 * Title: Inner: contact form slot
 * Slug: moku-floors/inner-form-contact
 * Categories: moku-floors
 * Keywords: contact, enquiry, form
 * Inserter: no
 * Description: Contact form slot; shows a Contact Form 7 or WPForms form when one exists, otherwise a mailto button.
 */
?>
<!-- wp:group {"className":"mk-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group mk-formbox"><?php
ob_start();
?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"mk-pill mk-pill-fill"} -->
<div class="wp-block-button mk-pill mk-pill-fill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@moku-floors.example?subject=<?php echo rawurlencode( moku_floors_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( moku_floors_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"mk-note"} -->
<p class="mk-note"><?php echo esc_html( moku_floors_t( 'forms_contact_note' ) ); ?></p>
<!-- /wp:paragraph -->
<?php
$mk_fallback = ob_get_clean();
echo shippress_form_slot( array(
	'kind'     => 'contact',
	'fallback' => $mk_fallback,
	'email'    => 'hello@moku-floors.example',
	'subject'  => moku_floors_t( 'forms_contact_subject' ),
) ); ?></div>
<!-- /wp:group -->
