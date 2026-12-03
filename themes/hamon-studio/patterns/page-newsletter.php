<?php
/**
 * Title: Page: newsletter
 * Slug: hamon-studio/page-newsletter
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: Newsletter page with the form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-formsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-formsec"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'news_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'news_p' ) ); ?></p>
<!-- /wp:paragraph -->

<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@hamon-studio.example',
	'label'   => hamon_studio_t( 'forms_email' ),
	'submit'  => hamon_studio_t( 'forms_subscribe' ),
	'notice'  => hamon_studio_t( 'forms_mail_notice' ),
	'subject' => hamon_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
