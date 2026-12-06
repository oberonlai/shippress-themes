<?php
/**
 * Title: Home: letter and contact
 * Slug: enshu-academy/front-letter
 * Categories: enshu-academy
 * Keywords: incident response, tabletop, fintech, course
 * Viewport Width: 1440
 * Description: Panel band split by a vertical rule: the newsletter form slot on the left and address, hours and email on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"letter","className":"ea-letter","layout":{"type":"default"}} -->
<section id="letter" class="wp-block-group alignfull ea-letter"><!-- wp:group {"className":"ea-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ea-wrap"><!-- wp:group {"className":"ea-letter__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ea-letter__grid"><!-- wp:group {"className":"ea-letter__l","layout":{"type":"default"}} -->
<div class="wp-block-group ea-letter__l"><!-- wp:heading {"className":"ea-big"} -->
<h2 class="wp-block-heading ea-big"><?php echo esc_html( enshu_academy_t( 'lt_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'lt_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"ea-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group ea-letter__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'seats@enshu-academy.example',
	'label'   => enshu_academy_t( 'forms_email' ),
	'submit'  => enshu_academy_t( 'forms_subscribe' ),
	'notice'  => enshu_academy_t( 'forms_mail_notice' ),
	'subject' => enshu_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-letter__r","layout":{"type":"default"}} -->
<div class="wp-block-group ea-letter__r"><!-- wp:heading {"className":"ea-big"} -->
<h2 class="wp-block-heading ea-big"><?php echo esc_html( enshu_academy_t( 'ct_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo wp_kses( enshu_academy_t( 'ct_a' ), array( 'br' => array() ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'f_phone' ) ); ?><br><a href="mailto:hello@enshu-academy.example"><?php echo wp_kses_post( enshu_academy_t( 'kf152c38a' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
