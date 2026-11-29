<?php
/**
 * Title: Contact form slot
 * Slug: kumori-layover/contact-form
 * Categories: kumori-layover
 * Inserter: no
 * Viewport Width: 1440
 * Description: The desk contact form: the first published CF7 or WPForms form when a plugin is active, otherwise the Email the desk button.
 */
?>
<!-- wp:group {"className":"kl-form-slot","layout":{"type":"default"}} -->
<div class="wp-block-group kl-form-slot"><?php
ob_start(); ?>
<div class="wp-block-buttons kl-btns"><div class="wp-block-button kl-btn"><a class="wp-block-button__link wp-element-button" href="mailto:desk@kumori-layover.example?subject=<?php echo esc_attr( rawurlencode( kumori_layover_t( 'forms_contact_subject' ) ) ); ?>"><?php echo esc_html( kumori_layover_t( 'contact_email' ) ); ?></a></div></div>
<p class="kl-form-note"><?php echo esc_html( kumori_layover_t( 'forms_contact_note' ) ); ?></p>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group -->
