<?php
/**
 * Title: Page: newsletter
 * Slug: saiyo-partners/page-newsletter
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Standard page newsletter.
 */
?>
<!-- wp:group {"className":"sy-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-phead"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'pg_nl_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--page"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--page"><?php echo esc_html( saiyo_partners_t( 'pg_nl_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( saiyo_partners_t( 'pg_nl_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-prose","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-prose"><!-- wp:group {"className":"sy-in sy-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-in--760"><!-- wp:group {"className":"sy-slot","layout":{"type":"default"}} -->
<div class="wp-block-group sy-slot"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'brief@saiyo-partners.example',
	'label'   => saiyo_partners_t( 'forms_email' ),
	'submit'  => saiyo_partners_t( 'forms_subscribe' ),
	'notice'  => saiyo_partners_t( 'forms_mail_notice' ),
	'subject' => saiyo_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sy-prose__p"} -->
<p class="sy-prose__p"><?php echo esc_html( saiyo_partners_t( 'nl_topics' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
