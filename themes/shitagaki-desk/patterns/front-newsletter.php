<?php
/**
 * Title: Home: early-access strip
 * Slug: shitagaki-desk/front-newsletter
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Mist band with the review-window waitlist text and the newsletter form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"waitlist","className":"sd-sec sd-nl","layout":{"type":"default"}} -->
<section id="waitlist" class="wp-block-group alignfull sd-sec sd-nl"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-nl__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sd-nl__grid"><!-- wp:group {"className":"sd-nl__t","layout":{"type":"default"}} -->
<div class="wp-block-group sd-nl__t"><!-- wp:paragraph {"className":"sd-label"} -->
<p class="sd-label"><?php echo esc_html( shitagaki_desk_t( 'lab_nl' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sd-h2"} -->
<h2 class="wp-block-heading sd-h2"><?php echo esc_html( shitagaki_desk_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-nl__f","layout":{"type":"default"}} -->
<div class="wp-block-group sd-nl__f"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shitagaki-desk.example',
	'label'   => shitagaki_desk_t( 'forms_email' ),
	'submit'  => shitagaki_desk_t( 'forms_subscribe' ),
	'notice'  => shitagaki_desk_t( 'forms_mail_notice' ),
	'subject' => shitagaki_desk_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
