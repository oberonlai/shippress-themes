<?php
/**
 * Title: Inner: newsletter form slot
 * Slug: shako-training/inner-form-newsletter
 * Categories: shako-training
 * Keywords: newsletter, intake dates, email
 * Inserter: no
 * Description: Intake-dates subscription slot (works without plugins through a mailto request).
 */
?>
<!-- wp:group {"className":"sh-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group sh-formbox"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shako-training.example',
	'label'   => shako_training_t( 'forms_email' ),
	'submit'  => shako_training_t( 'forms_subscribe' ),
	'notice'  => shako_training_t( 'forms_mail_notice' ),
	'subject' => shako_training_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group -->
