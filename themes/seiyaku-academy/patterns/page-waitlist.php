<?php
/**
 * Title: Page: Join the Cohort 10 waitlist
 * Slug: seiyaku-academy/page-waitlist
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Cohort 10 opens 13 April 2027. Dates first, and one free chapter.
 */
?>
<!-- wp:group {"className":"sy-sec sy-sec--white sy-pagehead","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white sy-pagehead"><!-- wp:group {"className":"sy-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap"><!-- wp:group {"className":"sy-panel","layout":{"type":"default"}} -->
<div class="wp-block-group sy-panel"><!-- wp:paragraph {"className":"sy-chip sy-chip--light"} -->
<p class="sy-chip sy-chip--light"><?php echo esc_html( seiyaku_academy_t( 'ke711da25' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--inner"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--inner"><?php echo esc_html( seiyaku_academy_t( 'ka0682b1b' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( seiyaku_academy_t( 'kc82af56f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-sec sy-sec--white","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white"><!-- wp:group {"className":"sy-wrap sy-prose","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap sy-prose"><!-- wp:paragraph {"className":"sy-body"} -->
<p class="sy-body"><?php echo esc_html( seiyaku_academy_t( 'kee658550' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sy-formwrap"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'enrol@seiyaku-academy.example',
	'label'   => seiyaku_academy_t( 'forms_email' ),
	'submit'  => seiyaku_academy_t( 'forms_subscribe' ),
	'notice'  => seiyaku_academy_t( 'forms_mail_notice' ),
	'subject' => seiyaku_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
