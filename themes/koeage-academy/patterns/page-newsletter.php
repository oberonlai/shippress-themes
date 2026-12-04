<?php
/**
 * Title: Page: newsletter
 * Slug: koeage-academy/page-newsletter
 * Categories: koeage-academy
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Pale panel heading and a centred white panel holding the Rehearsal Notes newsletter slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-phead"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:heading {"level":1,"className":"ka-h1"} -->
<h1 class="wp-block-heading ka-h1"><?php echo esc_html( koeage_academy_t( 'newsletter_title' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ka-lead"} -->
<p class="ka-lead"><?php echo esc_html( koeage_academy_t( 'newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ka-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:group {"className":"ka-panel ka-panel--narrow","layout":{"type":"default"}} --><div class="wp-block-group ka-panel ka-panel--narrow"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => koeage_academy_t( 'email_hello' ),
	'label'   => koeage_academy_t( 'forms_email' ),
	'submit'  => koeage_academy_t( 'forms_subscribe' ),
	'notice'  => koeage_academy_t( 'forms_mail_notice' ),
	'subject' => koeage_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
