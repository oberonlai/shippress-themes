<?php
/**
 * Title: Page: newsletter
 * Slug: enshu-academy/page-newsletter
 * Categories: enshu-academy
 * Keywords: newsletter
 * Viewport Width: 1440
 * Inserter: no
 * Description: Newsletter form slot.
 */
?>
<!-- wp:group {"className":"ea-sec ea-formpage","layout":{"type":"default"}} -->
<div class="wp-block-group ea-sec ea-formpage"><!-- wp:group {"className":"ea-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ea-wrap"><!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'fn_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"ea-formslot","layout":{"type":"default"}} -->
<div class="wp-block-group ea-formslot"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'seats@enshu-academy.example',
	'label'   => enshu_academy_t( 'forms_email' ),
	'submit'  => enshu_academy_t( 'forms_subscribe' ),
	'notice'  => enshu_academy_t( 'forms_mail_notice' ),
	'subject' => enshu_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
