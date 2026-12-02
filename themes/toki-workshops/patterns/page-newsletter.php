<?php
/**
 * Title: Page: waitlist
 * Slug: toki-workshops/page-newsletter
 * Categories: toki-workshops
 * Keywords: workshop, landing
 * Viewport Width: 1440
 * Description: Waitlist page: two paragraphs and the newsletter slot.
 */
?>
<!-- wp:group {"className":"tk-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead"><!-- wp:group {"className":"tk-wide tk-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-phead__in"><!-- wp:heading {"level":1,"className":"tk-h1 tk-h1--page"} -->
<h1 class="wp-block-heading tk-h1 tk-h1--page"><?php echo esc_html( toki_workshops_t( 'nl_h' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-sec"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'nl_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'nl_p2' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => toki_workshops_t( 'email' ),
	'label'   => toki_workshops_t( 'forms_email' ),
	'submit'  => toki_workshops_t( 'forms_subscribe' ),
	'notice'  => toki_workshops_t( 'forms_mail_notice' ),
	'subject' => toki_workshops_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
