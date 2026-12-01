<?php
/**
 * Title: Page: Bench Notes newsletter
 * Slug: hama-marine/page-newsletter
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Inserter: no
 * Description: Page: Bench Notes newsletter
 */
?>
<!-- wp:group {"className":"hm-sec hm-sec--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--pale"><!-- wp:group {"className":"hm-in hm-in--narrow hm-prose","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-in--narrow hm-prose"><!-- wp:heading {"level":2,"className":"hm-h2"} -->
<h2 class="wp-block-heading hm-h2"><?php echo esc_html( hama_marine_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'nl_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'nl_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div class="hm-notes__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'notes@hama-marine.example',
	'label'   => hama_marine_t( 'forms_email' ),
	'submit'  => hama_marine_t( 'forms_subscribe' ),
	'notice'  => hama_marine_t( 'forms_mail_notice' ),
	'subject' => hama_marine_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
