<?php
/**
 * Title: Form: contact on a white sheet
 * Slug: tsuzuri-partners/form-contact
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact slot on a white sheet; without a form plugin a mailto button to the studio.
 */
?>
<!-- wp:group {"className":"tp-in tp-in--760 tp-form tp-formsheet","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-in--760 tp-form tp-formsheet"><?php
ob_start(); ?>
<a class="wp-element-button tp-mailto" href="mailto:hello@tsuzuri-partners.example?subject=<?php echo rawurlencode( tp_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( tp_t( 'forms_studio_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group -->
