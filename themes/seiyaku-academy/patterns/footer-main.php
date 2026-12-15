<?php
/**
 * Title: Footer: address, pages, legal and waitlist
 * Slug: seiyaku-academy/footer-main
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Night footer: address and hours, page list, legal links and the Cohort 10 waitlist form.
 */
?>
<!-- wp:group {"className":"sy-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sy-footer"><!-- wp:group {"className":"sy-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sy-footer__grid"><!-- wp:group {"className":"sy-fcol sy-fcol--brand","layout":{"type":"default"}} -->
<div class="wp-block-group sy-fcol sy-fcol--brand"><!-- wp:paragraph {"className":"sy-fwordmark"} -->
<p class="sy-fwordmark"><?php echo esc_html( seiyaku_academy_t( 'ke84045fb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fp"} -->
<p class="sy-fp"><?php echo esc_html( seiyaku_academy_t( 'k735ca07d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fp"} -->
<p class="sy-fp"><?php echo esc_html( seiyaku_academy_t( 'kd90eadb5' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fp"} -->
<p class="sy-fp"><a href="mailto:enrol@seiyaku-academy.example">enrol@seiyaku-academy.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sy-fcol"><!-- wp:heading {"level":3,"className":"sy-fh"} -->
<h3 class="wp-block-heading sy-fh"><?php echo esc_html( seiyaku_academy_t( 'k453aceb0' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-fl"} -->
<p class="sy-fl"><a href="/about/"><?php echo esc_html( seiyaku_academy_t( 'k8f7f4c1c' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fl"} -->
<p class="sy-fl"><a href="/journal/"><?php echo esc_html( seiyaku_academy_t( 'k6b2b5614' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fl"} -->
<p class="sy-fl"><a href="/playbook-sample/"><?php echo esc_html( seiyaku_academy_t( 'k26a845f6' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fl"} -->
<p class="sy-fl"><a href="/for-teams/"><?php echo esc_html( seiyaku_academy_t( 'ke2061ddd' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fl"} -->
<p class="sy-fl"><a href="/contact/"><?php echo esc_html( seiyaku_academy_t( 'kbbaff128' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sy-fcol"><!-- wp:heading {"level":3,"className":"sy-fh"} -->
<h3 class="wp-block-heading sy-fh"><?php echo esc_html( seiyaku_academy_t( 'ka10a9bcd' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-fl"} -->
<p class="sy-fl"><a href="/privacy/"><?php echo esc_html( seiyaku_academy_t( 'kc5f29bb3' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fl"} -->
<p class="sy-fl"><a href="/terms/"><?php echo esc_html( seiyaku_academy_t( 'k6f1bf85c' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-fcol sy-fcol--news","layout":{"type":"default"}} -->
<div class="wp-block-group sy-fcol sy-fcol--news"><!-- wp:heading {"level":3,"className":"sy-fh"} -->
<h3 class="wp-block-heading sy-fh"><?php echo esc_html( seiyaku_academy_t( 'ka37c2900' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-fp"} -->
<p class="sy-fp"><?php echo esc_html( seiyaku_academy_t( 'k6f9cf508' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-fform","layout":{"type":"default"}} -->
<div class="wp-block-group sy-fform"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'enrol@seiyaku-academy.example',
	'label'   => seiyaku_academy_t( 'forms_email' ),
	'submit'  => seiyaku_academy_t( 'forms_subscribe' ),
	'notice'  => seiyaku_academy_t( 'forms_mail_notice' ),
	'subject' => seiyaku_academy_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-footer__base","layout":{"type":"default"}} -->
<div class="wp-block-group sy-footer__base"><!-- wp:paragraph {"className":"sy-fsmall"} -->
<p class="sy-fsmall"><?php echo esc_html( seiyaku_academy_t( 'k7b9af6ed' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
