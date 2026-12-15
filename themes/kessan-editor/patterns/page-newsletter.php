<?php
/**
 * Title: Page: The Proof Letter
 * Slug: kessan-editor/page-newsletter
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: Standalone subscribe page: one short monthly letter on report writing, email field and submit.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ke-sec ke-sec--white ke-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ke-sec ke-sec--white ke-sec--page"><!-- wp:group {"className":"ke-in","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in"><!-- wp:heading {"level":1,"className":"ke-h1 ke-h1--inner"} -->
<h1 class="wp-block-heading ke-h1 ke-h1--inner"><?php echo esc_html( kessan_editor_t( 'foot_sub_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-prose"} -->
<p class="ke-prose"><?php echo esc_html( kessan_editor_t( 'foot_sub_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kessan-editor.example',
	'label'   => kessan_editor_t( 'forms_email' ),
	'submit'  => kessan_editor_t( 'forms_subscribe' ),
	'notice'  => kessan_editor_t( 'forms_mail_notice' ),
	'subject' => kessan_editor_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
