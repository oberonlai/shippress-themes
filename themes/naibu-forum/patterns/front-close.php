<?php
/**
 * Title: Home: newsletter and apply band
 * Slug: naibu-forum/front-close
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Dark band: the Thursday notice slot at left, a single accent Apply pill at right.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--dark nf-sec--close","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--dark nf-sec--close"><!-- wp:group {"className":"nf-in nf-close","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in nf-close"><!-- wp:group {"className":"nf-close__l","layout":{"type":"default"}} -->
<div class="wp-block-group nf-close__l"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'nl_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"display-m","className":"nf-h2"} -->
<h2 class="wp-block-heading nf-h2 has-display-m-font-size"><?php echo esc_html( naibu_forum_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nf-close__form","layout":{"type":"default"}} -->
<div class="wp-block-group nf-close__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'membership@naibuforum.example',
	'label'   => naibu_forum_t( 'forms_email' ),
	'submit'  => naibu_forum_t( 'forms_subscribe' ),
	'notice'  => naibu_forum_t( 'forms_mail_notice' ),
	'subject' => naibu_forum_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-close__r","layout":{"type":"default"}} -->
<div class="wp-block-group nf-close__r"><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'nl_apply_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"nf-btns"} -->
<div class="wp-block-buttons nf-btns"><!-- wp:button {"className":"nf-btn"} -->
<div class="wp-block-button nf-btn"><a class="wp-block-button__link wp-element-button" href="/apply/"><?php echo esc_html( naibu_forum_t( 'cta_apply' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
