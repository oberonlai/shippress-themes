<?php
/**
 * Title: Inner: newsletter form slot
 * Slug: keisan-actuaries/inner-form-newsletter
 * Categories: keisan-actuaries
 * Keywords: newsletter, notes, email
 * Inserter: no
 * Description: Keisan Notes subscription slot (works without plugins through a mailto request).
 */
?>
<!-- wp:group {"className":"kz-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group kz-formbox"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@keisan-actuaries.example',
	'label'   => keisan_actuaries_t( 'forms_email' ),
	'submit'  => keisan_actuaries_t( 'forms_subscribe' ),
	'notice'  => keisan_actuaries_t( 'forms_mail_notice' ),
	'subject' => keisan_actuaries_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group -->
