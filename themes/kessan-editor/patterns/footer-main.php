<?php
/**
 * Title: Footer: studio, pages, subscribe
 * Slug: kessan-editor/footer-main
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer: studio and hours, page links, and a Proof Letter subscribe slot (email + submit, works without plugins).
 */
?>
<!-- wp:group {"align":"full","className":"ke-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ke-foot"><!-- wp:group {"className":"ke-in ke-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in ke-foot__grid"><!-- wp:group {"className":"ke-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ke-foot__col"><!-- wp:paragraph {"className":"ke-foot__h"} -->
<p class="ke-foot__h"><?php echo esc_html( kessan_editor_t( 'foot_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ke-foot__p"} -->
<p class="ke-foot__p"><?php echo esc_html( kessan_editor_t( 'foot_studio' ) ); ?><br><?php echo esc_html( kessan_editor_t( 'foot_hours1' ) ); ?><br><?php echo esc_html( kessan_editor_t( 'foot_hours2' ) ); ?><br><a href="mailto:hello@kessan-editor.example">hello@kessan-editor.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ke-foot__col"><!-- wp:paragraph {"className":"ke-foot__h"} -->
<p class="ke-foot__h"><?php echo esc_html( kessan_editor_t( 'foot_pages_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ke-foot__p ke-foot__links"} -->
<p class="ke-foot__p ke-foot__links"><a href="/about/"><?php echo esc_html( kessan_editor_t( 'nav_about' ) ); ?></a><br><a href="/method/"><?php echo esc_html( kessan_editor_t( 'nav_method' ) ); ?></a><br><a href="/services/"><?php echo esc_html( kessan_editor_t( 'nav_services' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( kessan_editor_t( 'nav_fees' ) ); ?></a><br><a href="/reports/"><?php echo esc_html( kessan_editor_t( 'nav_reports' ) ); ?></a><br><a href="/notes/"><?php echo esc_html( kessan_editor_t( 'nav_notes' ) ); ?></a><br><a href="/booking/"><?php echo esc_html( kessan_editor_t( 'nav_booking' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( kessan_editor_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-foot__col ke-foot__sub","layout":{"type":"default"}} -->
<div class="wp-block-group ke-foot__col ke-foot__sub"><!-- wp:paragraph {"className":"ke-foot__h"} -->
<p class="ke-foot__h"><?php echo esc_html( kessan_editor_t( 'foot_sub_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ke-foot__p"} -->
<p class="ke-foot__p"><?php echo esc_html( kessan_editor_t( 'foot_sub_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kessan-editor.example',
	'label'   => kessan_editor_t( 'forms_email' ),
	'submit'  => kessan_editor_t( 'forms_subscribe' ),
	'notice'  => kessan_editor_t( 'forms_mail_notice' ),
	'subject' => kessan_editor_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-in ke-foot__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in ke-foot__bar"><!-- wp:paragraph {"className":"ke-foot__c"} -->
<p class="ke-foot__c"><?php echo esc_html( kessan_editor_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
