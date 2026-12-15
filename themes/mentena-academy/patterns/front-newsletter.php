<?php
/**
 * Title: Home: newsletter strip
 * Slug: mentena-academy/front-newsletter
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Quiet-ground strip with a light heading, one sentence and the newsletter form slot (email and submit work without plugins).
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--news","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--news"><!-- wp:group {"className":"ma-col","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ma-h2"} -->
<h2 class="wp-block-heading ma-h2 has-x-large-font-size"><?php echo esc_html( mentena_academy_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ma-body"} -->
<p class="ma-body"><?php echo esc_html( mentena_academy_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ma-news__form","layout":{"type":"default"}} -->
<div class="wp-block-group ma-news__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@mentena-academy.example',
	'label'   => mentena_academy_t( 'forms_email' ),
	'submit'  => mentena_academy_t( 'forms_subscribe' ),
	'notice'  => mentena_academy_t( 'forms_mail_notice' ),
	'subject' => mentena_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ma-consent"} -->
<p class="ma-consent"><?php echo esc_html( mentena_academy_t( 'nl_consent' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
