<?php
/**
 * Title: Page: Waitlist (newsletter)
 * Slug: hyoban-partners/page-newsletter
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Waitlist with the newsletter form slot.
 */
?>
<!-- wp:group {"className":"hp-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-phead"><!-- wp:group {"className":"hp-in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in"><!-- wp:group {"className":"hp-strip","layout":{"type":"default"}} -->
<div class="wp-block-group hp-strip"><!-- wp:paragraph {"className":"hp-eyebrow"} -->
<p class="hp-eyebrow"><?php echo esc_html( hyoban_partners_t( 'wl_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"hp-h2"} -->
<h1 class="wp-block-heading hp-h2"><?php echo esc_html( hyoban_partners_t( 'wl_t' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"hp-lead"} -->
<p class="hp-lead"><?php echo esc_html( hyoban_partners_t( 'wl_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hp-in hp-sec hp-sec--pad","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in hp-sec hp-sec--pad"><!-- wp:group {"className":"hp-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@hyoban-partners.example',
	'label'   => hyoban_partners_t( 'forms_email' ),
	'submit'  => hyoban_partners_t( 'forms_subscribe' ),
	'notice'  => hyoban_partners_t( 'forms_mail_notice' ),
	'subject' => hyoban_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
