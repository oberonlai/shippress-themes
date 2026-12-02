<?php
/**
 * Title: Page: Newsletter
 * Slug: miru-academy/page-newsletter
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Page: Newsletter
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec"><!-- wp:group {"className":"mi-wrap mi-prose","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap mi-prose"><!-- wp:paragraph {"className":"mi-lede"} -->
<p class="mi-lede"><?php echo esc_html( miru_academy_t( 'nl_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-news mi-news--page","layout":{"type":"default"}} -->
<div class="wp-block-group mi-news mi-news--page"><!-- wp:group {"className":"mi-news__form","layout":{"type":"default"}} -->
<div class="wp-block-group mi-news__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@miru-academy.example',
	'label'   => miru_academy_t( 'forms_email' ),
	'submit'  => miru_academy_t( 'forms_subscribe' ),
	'notice'  => miru_academy_t( 'forms_mail_notice' ),
	'subject' => miru_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
