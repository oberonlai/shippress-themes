<?php
/**
 * Title: Page: newsletter
 * Slug: shitagaki-desk/page-newsletter
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Early access to review windows: standalone waitlist page with the newsletter form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-pagehead"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:html -->
<h1 class="sd-name sd-name--inner"><span class="sd-name__l1"><?php echo esc_html( shitagaki_desk_t( 'nlp_n1' ) ); ?></span><span class="sd-name__l2"><?php echo esc_html( shitagaki_desk_t( 'nlp_n2' ) ); ?></span></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"sd-lead sd-lead--page"} -->
<p class="sd-lead sd-lead--page"><?php echo esc_html( shitagaki_desk_t( 'nlp_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:html -->
<figure class="sd-wide"><img src="<?php echo shitagaki_desk_img( 'newsletter-mail.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_newsletter-mail' ); ?>" width="1200" height="800" loading="lazy"/></figure>
<!-- /wp:html --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-about","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-about"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-open ","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open "><!-- wp:group {"className":"sd-open__l","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__l"><!-- wp:paragraph {"className":"sd-label"} -->
<p class="sd-label"><?php echo esc_html( shitagaki_desk_t( 'lab_nlp' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sd-vt"} -->
<h2 class="wp-block-heading sd-vt"><?php echo esc_html( shitagaki_desk_t( 'nlp_ttl' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-open__r","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__r"><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'nlp_s1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'nlp_s1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'nlp_s2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'nlp_s2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sd-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group sd-formcard"><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'nlp_card' ) ); ?></h3>
<!-- /wp:heading --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shitagaki-desk.example',
	'label'   => shitagaki_desk_t( 'forms_email' ),
	'submit'  => shitagaki_desk_t( 'forms_subscribe' ),
	'notice'  => shitagaki_desk_t( 'forms_mail_notice' ),
	'subject' => shitagaki_desk_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
