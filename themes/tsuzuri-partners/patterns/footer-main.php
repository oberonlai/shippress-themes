<?php
/**
 * Title: Footer: newsletter sheet, sunflower slanted slab, outline address sheet
 * Slug: tsuzuri-partners/footer-main
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: The Second Letter newsletter sheet (works without plugins), then a sunflower slab with a slanted top edge, link columns, and a tilted outline address sheet.
 */
?>
<!-- wp:group {"align":"full","className":"tp-news","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tp-news"><!-- wp:group {"className":"tp-news__sheet","layout":{"type":"default"}} -->
<div class="wp-block-group tp-news__sheet"><!-- wp:group {"className":"tp-news__l","layout":{"type":"default"}} -->
<div class="wp-block-group tp-news__l"><!-- wp:heading {"level":2,"className":"tp-news__t"} -->
<h2 class="wp-block-heading tp-news__t"><?php echo esc_html( tp_t( 'foot_news_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tp-news__p"} -->
<p class="tp-news__p"><?php echo esc_html( tp_t( 'foot_news_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tp-news__r tp-form","layout":{"type":"default"}} -->
<div class="wp-block-group tp-news__r tp-form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'audit@tsuzuri-partners.example',
	'label'   => tp_t( 'forms_email' ),
	'submit'  => tp_t( 'forms_subscribe' ),
	'notice'  => tp_t( 'forms_mail_notice' ),
	'subject' => tp_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"align":"full","className":"tp-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tp-foot"><!-- wp:group {"className":"tp-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group tp-foot__in"><!-- wp:group {"className":"tp-foot__slab","layout":{"type":"default"}} -->
<div class="wp-block-group tp-foot__slab"><!-- wp:paragraph {"className":"tp-foot__brand"} -->
<p class="tp-foot__brand"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tp-foot__cols","layout":{"type":"default"}} -->
<div class="wp-block-group tp-foot__cols"><!-- wp:paragraph {"className":"tp-foot__links"} -->
<p class="tp-foot__links"><a href="/about/"><?php echo esc_html( tp_t( 'nav_about' ) ); ?></a><br><a href="/method/"><?php echo esc_html( tp_t( 'nav_method' ) ); ?></a><br><a href="/cases/"><?php echo esc_html( tp_t( 'nav_cases' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( tp_t( 'nav_fees' ) ); ?></a><br><a href="/people/"><?php echo esc_html( tp_t( 'nav_people' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-foot__links"} -->
<p class="tp-foot__links"><a href="/notes/"><?php echo esc_html( tp_t( 'nav_notes' ) ); ?></a><br><a href="/second-letter/"><?php echo esc_html( tp_t( 'nav_second' ) ); ?></a><br><a href="/audit/"><?php echo esc_html( tp_t( 'nav_audit' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( tp_t( 'nav_contact' ) ); ?></a><br><a href="/privacy/"><?php echo esc_html( tp_t( 'nav_privacy' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tp-foot__copy"} -->
<p class="tp-foot__copy"><?php echo esc_html( tp_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tp-foot__sheet","layout":{"type":"default"}} -->
<div class="wp-block-group tp-foot__sheet"><!-- wp:paragraph {"className":"tp-foot__addr"} -->
<p class="tp-foot__addr"><?php echo esc_html( tp_t( 'foot_addr_1' ) ); ?><br><?php echo esc_html( tp_t( 'foot_addr_2' ) ); ?><br><?php echo esc_html( tp_t( 'foot_addr_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-foot__addr"} -->
<p class="tp-foot__addr"><?php echo esc_html( tp_t( 'foot_hours_1' ) ); ?><br><?php echo esc_html( tp_t( 'foot_hours_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-foot__addr"} -->
<p class="tp-foot__addr"><a href="mailto:hello@tsuzuri-partners.example">hello@tsuzuri-partners.example</a><br><a href="mailto:audit@tsuzuri-partners.example">audit@tsuzuri-partners.example</a><br><?php echo esc_html( tp_t( 'foot_phone' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
