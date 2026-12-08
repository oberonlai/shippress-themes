<?php
/**
 * Title: Form: newsletter on a paper card
 * Slug: aida-counsel/form-letters
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Newsletter slot on a light paper card; without plugins a required email field and a mailto request with a clear notice.
 */
?>
<!-- wp:group {"className":"ac-in ac-in--760 ac-paper ac-form","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-in--760 ac-paper ac-form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'prep@aida-counsel.example',
	'label'   => aida_counsel_t( 'forms_email' ),
	'submit'  => aida_counsel_t( 'forms_subscribe' ),
	'notice'  => aida_counsel_t( 'forms_mail_notice' ),
	'subject' => aida_counsel_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group -->
