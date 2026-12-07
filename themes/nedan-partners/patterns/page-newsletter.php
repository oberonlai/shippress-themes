<?php
/**
 * Title: Page: newsletter, the monthly price note
 * Slug: nedan-partners/page-newsletter
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: Standalone subscribe page: a slate title bar, a short description, the last three issue titles and the email slot in a white card.
 */
?>
<!-- wp:group {"className":"np-bar","layout":{"type":"default"}} -->
<div class="wp-block-group np-bar"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'nlp_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"np-h1 np-h1--in"} -->
<h1 class="wp-block-heading np-h1 np-h1--in"><?php echo esc_html( nedan_partners_t( 'nlp_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-lede np-lede--in"} -->
<p class="np-lede np-lede--in"><?php echo esc_html( nedan_partners_t( 'nlp_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-wrap np-nlp","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-nlp"><!-- wp:group {"className":"np-nlp__card","layout":{"type":"default"}} -->
<div class="wp-block-group np-nlp__card"><!-- wp:heading {"level":2,"className":"np-h2"} -->
<h2 class="wp-block-heading np-h2"><?php echo esc_html( nedan_partners_t( 'nlp_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'nlp_p' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@nedanpartners.example',
	'label'   => nedan_partners_t( 'forms_email' ),
	'submit'  => nedan_partners_t( 'forms_subscribe' ),
	'notice'  => nedan_partners_t( 'forms_mail_notice' ),
	'subject' => nedan_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-nlp__issues","layout":{"type":"default"}} -->
<div class="wp-block-group np-nlp__issues"><!-- wp:paragraph {"className":"np-label np-label--s"} -->
<p class="np-label np-label--s"><?php echo esc_html( nedan_partners_t( 'nlp_issues' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="np-ticks"><li><?php echo esc_html( nedan_partners_t( 'nlp_i1' ) ); ?></li><li><?php echo esc_html( nedan_partners_t( 'nlp_i2' ) ); ?></li><li><?php echo esc_html( nedan_partners_t( 'nlp_i3' ) ); ?></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
