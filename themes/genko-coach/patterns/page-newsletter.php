<?php
/**
 * Title: Page: Newsletter
 * Slug: genko-coach/page-newsletter
 * Categories: genko-coach
 * Keywords: newsletter
 * Viewport Width: 1440
 * Description: The window letter: what it is, and the subscribe slot with an email field that works without a plugin.
 */
?>
<!-- wp:group {"className":"gk-wrap gk-pageblock","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap gk-pageblock"><!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'newsletter_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( genko_coach_t( 'newsletter_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","anchor":"subscribe","className":"gk-sec gk-pageform","layout":{"type":"default"}} -->
<div id="subscribe" class="wp-block-group alignfull gk-sec gk-pageform"><!-- wp:group {"className":"gk-wrap gk-letter-page","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap gk-letter-page"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@genko-coach.example',
	'label'   => genko_coach_t( 'forms_email' ),
	'submit'  => genko_coach_t( 'forms_subscribe' ),
	'notice'  => genko_coach_t( 'forms_mail_notice' ),
	'subject' => genko_coach_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
