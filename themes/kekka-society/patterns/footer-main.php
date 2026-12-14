<?php
/**
 * Title: Footer: seal, address, links and the monthly letter
 * Slug: kekka-society/footer-main
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Navy footer band: white seal and address, office hours, society links, the newsletter slot on a dark ground, a grey Page top cell.
 */
?>
<!-- wp:group {"align":"full","className":"kk-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-foot"><!-- wp:group {"className":"kk-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__in"><!-- wp:group {"className":"kk-foot__col kk-foot__id","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__col kk-foot__id"><!-- wp:html -->
<svg class="kk-foot__seal" viewBox="0 0 72 72" aria-hidden="true" focusable="false"><circle cx="36" cy="36" r="34"/><circle cx="36" cy="36" r="27"/><path d="M22 44 L32 34 L40 39 L52 26"/></svg>
<!-- /wp:html --><!-- wp:paragraph {"className":"kk-foot__name"} -->
<p class="kk-foot__name"><?php echo esc_html( kekka_society_t( 'foot_name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-foot__p"} -->
<p class="kk-foot__p"><?php echo esc_html( kekka_society_t( 'foot_addr1' ) ); ?><br><?php echo esc_html( kekka_society_t( 'foot_addr2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__col"><!-- wp:paragraph {"className":"kk-foot__h"} -->
<p class="kk-foot__h"><?php echo esc_html( kekka_society_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-foot__p"} -->
<p class="kk-foot__p"><?php echo esc_html( kekka_society_t( 'foot_hours' ) ); ?><br><?php echo esc_html( kekka_society_t( 'foot_apps' ) ); ?><br><?php echo esc_html( kekka_society_t( 'foot_mail' ) ); ?><br><a href="mailto:hello@kekka-society.example">hello@kekka-society.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__col"><!-- wp:paragraph {"className":"kk-foot__h"} -->
<p class="kk-foot__h"><?php echo esc_html( kekka_society_t( 'foot_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-foot__p kk-foot__links"} -->
<p class="kk-foot__p kk-foot__links"><a href="/about/"><?php echo esc_html( kekka_society_t( 'nav_society' ) ); ?></a><br><a href="/member-paths/"><?php echo esc_html( kekka_society_t( 'nav_paths' ) ); ?></a><br><a href="/who-joins/"><?php echo esc_html( kekka_society_t( 'nav_who' ) ); ?></a><br><a href="/chapters/"><?php echo esc_html( kekka_society_t( 'nav_chapters' ) ); ?></a><br><a href="/events/"><?php echo esc_html( kekka_society_t( 'nav_events' ) ); ?></a><br><a href="/membership/"><?php echo esc_html( kekka_society_t( 'nav_membership' ) ); ?></a><br><a href="/notes/"><?php echo esc_html( kekka_society_t( 'nav_notes' ) ); ?></a><br><a href="/newsletter/"><?php echo esc_html( kekka_society_t( 'nav_newsletter' ) ); ?></a><br><a href="/apply/"><?php echo esc_html( kekka_society_t( 'cta_apply' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-foot__col kk-foot__news kk-dark","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__col kk-foot__news kk-dark"><!-- wp:paragraph {"className":"kk-foot__h"} -->
<p class="kk-foot__h"><?php echo esc_html( kekka_society_t( 'foot_news_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-foot__p"} -->
<p class="kk-foot__p"><?php echo esc_html( kekka_society_t( 'foot_news_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<div class="kk-form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kekka-society.example',
	'label'   => kekka_society_t( 'forms_email' ),
	'submit'  => kekka_society_t( 'forms_subscribe' ),
	'notice'  => kekka_society_t( 'forms_mail_notice' ),
	'subject' => kekka_society_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-foot__in kk-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__in kk-foot__base"><!-- wp:paragraph {"className":"kk-foot__small"} -->
<p class="kk-foot__small"><?php echo esc_html( kekka_society_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="kk-pagetop" href="#top"><svg viewBox="0 0 16 10" aria-hidden="true" focusable="false"><path d="M1 9 L8 2 L15 9"/></svg><span><?php echo esc_html( kekka_society_t( 'foot_top' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
