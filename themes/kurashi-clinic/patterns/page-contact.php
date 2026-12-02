<?php
/**
 * Title: Page: contact form
 * Slug: kurashi-clinic/page-contact
 * Categories: kurashi-clinic
 * Keywords: clinic, contact, form
 * Viewport Width: 1440
 * Inserter: no
 * Description: The contact form slot with a mailto button to the front desk as its fallback.
 */
?>
<?php ob_start(); ?>
<a class="wp-element-button kc-btn" href="mailto:hello@kurashi-clinic.example?subject=<?php echo rawurlencode( kurashi_clinic_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( kurashi_clinic_t( 'contact_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
