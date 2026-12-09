<?php
/**
 * Title: Form: newsletter on a white sheet
 * Slug: tsuzuri-partners/form-letters
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Newsletter slot on a white sheet; without plugins a required email field and a mailto request with a clear notice.
 */
?>
<!-- wp:group {"className":"tp-in tp-in--760 tp-form tp-formsheet","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-in--760 tp-form tp-formsheet"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'audit@tsuzuri-partners.example',
	'label'   => tp_t( 'forms_email' ),
	'submit'  => tp_t( 'forms_subscribe' ),
	'notice'  => tp_t( 'forms_mail_notice' ),
	'subject' => tp_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group -->
