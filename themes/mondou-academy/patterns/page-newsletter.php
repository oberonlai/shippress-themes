<?php
/**
 * Title: Page: waitlist
 * Slug: mondou-academy/page-newsletter
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Field head, the waitlist form slot on ink, then three text rows on how it works.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-pagehead"><!-- wp:group {"className":"mo-in mo-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-pagehead__in"><!-- wp:paragraph {"className":"mo-eyebrow"} -->
<p class="mo-eyebrow"><?php echo esc_html( mondou_academy_t( 'ph_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"x-large","className":"mo-btitle mo-btitle--page"} -->
<h1 class="wp-block-heading mo-btitle mo-btitle--page has-x-large-font-size"><?php echo esc_html( mondou_academy_t( 'p_newsletter_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-bstrap"} -->
<p class="mo-bstrap"><?php echo esc_html( mondou_academy_t( 'p_newsletter_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--ink","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-sec mo-sec--ink"><!-- wp:group {"className":"mo-in mo-in--760 mo-wait","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-in--760 mo-wait"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@mondou-academy.example',
	'label'   => mondou_academy_t( 'forms_email' ),
	'submit'  => mondou_academy_t( 'forms_subscribe' ),
	'notice'  => mondou_academy_t( 'forms_mail_notice' ),
	'subject' => mondou_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--light","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-sec mo-sec--light"><!-- wp:group {"className":"mo-in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in"><!-- wp:group {"className":"mo-prows","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prows"><!-- wp:group {"className":"mo-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prow"><!-- wp:heading {"level":2,"className":"mo-h3"} -->
<h2 class="wp-block-heading mo-h3"><?php echo esc_html( mondou_academy_t( 'p_newsletter_1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body"} -->
<p class="mo-body"><?php echo esc_html( mondou_academy_t( 'p_newsletter_1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prow"><!-- wp:heading {"level":2,"className":"mo-h3"} -->
<h2 class="wp-block-heading mo-h3"><?php echo esc_html( mondou_academy_t( 'p_newsletter_2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body"} -->
<p class="mo-body"><?php echo esc_html( mondou_academy_t( 'p_newsletter_2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-prow","layout":{"type":"default"}} -->
<div class="wp-block-group mo-prow"><!-- wp:heading {"level":2,"className":"mo-h3"} -->
<h2 class="wp-block-heading mo-h3"><?php echo esc_html( mondou_academy_t( 'p_newsletter_3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-body"} -->
<p class="mo-body"><?php echo esc_html( mondou_academy_t( 'p_newsletter_3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
