<?php
/**
 * Title: Footer: address, hours, links and emails
 * Slug: kimeru-academy/footer-main
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer in four columns: wordmark and address, hours, page links and the two email addresses, with a copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"ki-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ki-foot"><!-- wp:group {"className":"ki-foot__in ki-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ki-foot__in ki-foot__grid"><!-- wp:group {"className":"ki-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ki-foot__col"><!-- wp:html -->
<p class="ki-foot__brand"><span class="ki-brand__sq" aria-hidden="true"></span><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></p>
<!-- /wp:html --><!-- wp:paragraph -->
<p><?php echo kimeru_academy_lines( 'foot_address' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ki-foot__col"><!-- wp:paragraph {"className":"ki-foot__h"} -->
<p class="ki-foot__h"><?php echo esc_html( kimeru_academy_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo kimeru_academy_lines( 'foot_hours' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ki-foot__col"><!-- wp:paragraph {"className":"ki-foot__h"} -->
<p class="ki-foot__h"><?php echo esc_html( kimeru_academy_t( 'foot_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-foot__links"} -->
<p class="ki-foot__links"><a href="/syllabus/"><?php echo esc_html( kimeru_academy_t( 'nav_syllabus' ) ); ?></a><br><a href="/cohorts/"><?php echo esc_html( kimeru_academy_t( 'nav_cohorts_fees' ) ); ?></a><br><a href="/demo-day/"><?php echo esc_html( kimeru_academy_t( 'nav_demo_day' ) ); ?></a><br><a href="/stories/"><?php echo esc_html( kimeru_academy_t( 'nav_stories' ) ); ?></a><br><a href="/about/"><?php echo esc_html( kimeru_academy_t( 'nav_about' ) ); ?></a><br><a href="/news/"><?php echo esc_html( kimeru_academy_t( 'nav_news' ) ); ?></a><br><a href="/waitlist/"><?php echo esc_html( kimeru_academy_t( 'nav_waitlist' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( kimeru_academy_t( 'nav_contact' ) ); ?></a><br><a href="/privacy/"><?php echo esc_html( kimeru_academy_t( 'nav_privacy' ) ); ?></a><br><a href="/terms/"><?php echo esc_html( kimeru_academy_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ki-foot__col"><!-- wp:paragraph {"className":"ki-foot__h"} -->
<p class="ki-foot__h"><?php echo esc_html( kimeru_academy_t( 'foot_write_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( kimeru_academy_t( 'foot_general' ) ); ?><br><a href="mailto:hello@kimeru-academy.example">hello@kimeru-academy.example</a><br><?php echo esc_html( kimeru_academy_t( 'foot_booking' ) ); ?><br><a href="mailto:book@kimeru-academy.example">book@kimeru-academy.example</a><br><?php echo esc_html( kimeru_academy_t( 'foot_nophone' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-foot__in ki-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group ki-foot__in ki-foot__base"><!-- wp:paragraph -->
<p><?php echo esc_html( kimeru_academy_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
