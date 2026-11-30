<?php
/**
 * Title: Inner: newsletter form slot
 * Slug: moku-floors/inner-form-newsletter
 * Categories: moku-floors
 * Keywords: newsletter, floor notes, email
 * Inserter: no
 * Description: Floor Notes subscription slot (works without plugins through a mailto request).
 */
?>
<!-- wp:group {"className":"mk-formbox mk-notes","layout":{"type":"default"}} -->
<div class="wp-block-group mk-formbox mk-notes"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@moku-floors.example',
	'label'   => moku_floors_t( 'forms_email' ),
	'submit'  => moku_floors_t( 'forms_subscribe' ),
	'notice'  => moku_floors_t( 'forms_mail_notice' ),
	'subject' => moku_floors_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group -->
