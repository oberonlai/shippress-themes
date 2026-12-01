<?php
/**
 * Title: Home: Bench Notes newsletter band
 * Slug: hama-marine/front-notes
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Description: Home: Bench Notes newsletter band
 */
?>
<!-- wp:group {"anchor":"bench-notes","className":"hm-sec hm-sec--pale hm-notes","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section id="bench-notes" class="wp-block-group alignfull hm-sec hm-sec--pale hm-notes"><!-- wp:group {"className":"hm-in hm-in--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-in--narrow"><!-- wp:heading {"level":2,"className":"hm-h2"} -->
<h2 class="wp-block-heading hm-h2"><?php echo esc_html( hama_marine_t( 'notes_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hm-sub"} -->
<p class="hm-sub"><?php echo esc_html( hama_marine_t( 'notes_sub' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-notes__line"} -->
<p class="hm-notes__line"><?php echo esc_html( hama_marine_t( 'notes_line' ) ); ?></p>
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
