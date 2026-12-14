<?php
/**
 * Title: Footer: split wordmark, link columns, address and hours
 * Slug: shanai-academy/footer-main
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer: the split wordmark between two white rules, three link columns, address, hours, legal row and a flat emerald back-to-top tab.
 */
?>
<!-- wp:group {"align":"full","className":"sa-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sa-foot"><!-- wp:group {"className":"sa-in sa-foot__mark","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-foot__mark"><!-- wp:paragraph {"className":"sa-foot__wl"} -->
<p class="sa-foot__wl"><?php echo esc_html( shanai_academy_t( 'wm_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-foot__vr","layout":{"type":"default"}} -->
<div class="wp-block-group sa-foot__vr"></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sa-foot__wr"} -->
<p class="sa-foot__wr"><?php echo esc_html( shanai_academy_t( 'wm_r' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-in sa-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-foot__grid"><!-- wp:group {"className":"sa-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sa-foot__col"><!-- wp:paragraph {"className":"sa-foot__h"} -->
<p class="sa-foot__h"><?php echo esc_html( shanai_academy_t( 'foot_h_course' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-foot__links"} -->
<p class="sa-foot__links"><a href="/course/"><?php echo esc_html( shanai_academy_t( 'nav_course' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( shanai_academy_t( 'nav_fees' ) ); ?></a><br><a href="/teams/"><?php echo esc_html( shanai_academy_t( 'nav_teams' ) ); ?></a><br><a href="/enrol/"><?php echo esc_html( shanai_academy_t( 'nav_enrol' ) ); ?></a><br><a href="/faq/"><?php echo esc_html( shanai_academy_t( 'nav_faq' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sa-foot__col"><!-- wp:paragraph {"className":"sa-foot__h"} -->
<p class="sa-foot__h"><?php echo esc_html( shanai_academy_t( 'foot_h_academy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-foot__links"} -->
<p class="sa-foot__links"><a href="/about/"><?php echo esc_html( shanai_academy_t( 'nav_about' ) ); ?></a><br><a href="/tutors/"><?php echo esc_html( shanai_academy_t( 'nav_tutors' ) ); ?></a><br><a href="/stories/"><?php echo esc_html( shanai_academy_t( 'nav_stories' ) ); ?></a><br><a href="/journal/"><?php echo esc_html( shanai_academy_t( 'nav_journal' ) ); ?></a><br><a href="/newsletter/"><?php echo esc_html( shanai_academy_t( 'nav_newsletter' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sa-foot__col"><!-- wp:paragraph {"className":"sa-foot__h"} -->
<p class="sa-foot__h"><?php echo esc_html( shanai_academy_t( 'foot_h_visit' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-foot__t"} -->
<p class="sa-foot__t"><?php echo esc_html( shanai_academy_t( 'foot_addr' ) ); ?><br><?php echo esc_html( shanai_academy_t( 'foot_hours' ) ); ?><br><?php echo esc_html( shanai_academy_t( 'foot_reply' ) ); ?><br><a href="/contact/"><?php echo esc_html( shanai_academy_t( 'foot_email' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-in sa-foot__legal","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-foot__legal"><!-- wp:paragraph {"className":"sa-foot__c"} -->
<p class="sa-foot__c"><?php echo esc_html( shanai_academy_t( 'foot_copy' ) ); ?> <a href="/privacy/"><?php echo esc_html( shanai_academy_t( 'nav_privacy' ) ); ?></a> · <a href="/terms/"><?php echo esc_html( shanai_academy_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-foot__top"} -->
<p class="sa-foot__top"><a href="#top"><?php echo esc_html( shanai_academy_t( 'foot_top' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
