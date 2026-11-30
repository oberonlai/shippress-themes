<?php
/**
 * Title: Form: contact
 * Slug: shikai-clinic/form-contact
 * Categories: shikai-clinic
 * Keywords: eye clinic, form, first visit
 * Viewport Width: 1440
 * Description: The contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"sk-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sk-formwrap"><?php
ob_start(); ?>
<p class="sk-form-fallback"><a class="wp-element-button sk-pill" href="mailto:hello@shikai-clinic.example?subject=<?php echo rawurlencode( shikai_clinic_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( shikai_clinic_t( 'contact_email' ) ); ?></a></p>
<p class="sk-form-note"><?php echo esc_html( shikai_clinic_t( 'forms_contact_note' ) ); ?></p>
<?php
$sk_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $sk_fallback ) );
?></div>
<!-- /wp:group -->
