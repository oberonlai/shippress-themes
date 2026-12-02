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
<section class="wp-block-group alignfull mi-sec"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:paragraph {"className":"mi-lede"} -->
<p class="mi-lede"><?php echo esc_html( miru_academy_t( 'newsletter_lede' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-split mi-split--form","layout":{"type":"default"}} -->
<div class="wp-block-group mi-split mi-split--form"><!-- wp:group {"className":"mi-split__t mi-stack","layout":{"type":"default"}} -->
<div class="wp-block-group mi-split__t mi-stack"><!-- wp:group {"className":"mi-person","layout":{"type":"default"}} -->
<div class="wp-block-group mi-person"><!-- wp:heading {"level":3,"className":"mi-tutor__n"} -->
<h3 class="wp-block-heading mi-tutor__n"><?php echo esc_html( miru_academy_t( 'newsletter_0h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'newsletter_0b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-person","layout":{"type":"default"}} -->
<div class="wp-block-group mi-person"><!-- wp:heading {"level":3,"className":"mi-tutor__n"} -->
<h3 class="wp-block-heading mi-tutor__n"><?php echo esc_html( miru_academy_t( 'newsletter_1h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'newsletter_1b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-split__i","layout":{"type":"default"}} -->
<div class="wp-block-group mi-split__i"><!-- wp:group {"className":"mi-news mi-news--page","layout":{"type":"default"}} -->
<div class="wp-block-group mi-news mi-news--page"><!-- wp:heading {"className":"mi-news__t"} -->
<h2 class="wp-block-heading mi-news__t"><?php echo esc_html( miru_academy_t( 'newsletter_2h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-news__d"} -->
<p class="mi-news__d"><?php echo esc_html( miru_academy_t( 'newsletter_2b' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-news__form","layout":{"type":"default"}} -->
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
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
