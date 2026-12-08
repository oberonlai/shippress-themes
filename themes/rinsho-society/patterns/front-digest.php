<?php
/**
 * Title: Front: the Monday digest
 * Slug: rinsho-society/front-digest
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: A pale mauve band with the newsletter slot: heading and one sentence on the left, a working email field and submit on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-digest","layout":{"type":"default"},"anchor":"digest"} -->
<section id="digest" class="wp-block-group alignfull rs-digest"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-digest__grid","layout":{"type":"default"}} -->
<div class="wp-block-group rs-digest__grid"><!-- wp:group {"className":"rs-digest__text","layout":{"type":"default"}} -->
<div class="wp-block-group rs-digest__text"><!-- wp:heading {"className":"rs-h2 rs-h2--digest"} -->
<h2 class="wp-block-heading rs-h2 rs-h2--digest"><?php echo wp_kses_post( rinsho_society_t( 'kf1b22e93' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"rs-body"} -->
<p class="rs-body"><?php echo wp_kses_post( rinsho_society_t( 'k09aa5d76' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-digest__form","layout":{"type":"default"}} -->
<div class="wp-block-group rs-digest__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@rinsho-society.example',
	'label'   => rinsho_society_t( 'forms_email' ),
	'submit'  => rinsho_society_t( 'forms_subscribe' ),
	'notice'  => rinsho_society_t( 'forms_mail_notice' ),
	'subject' => rinsho_society_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
