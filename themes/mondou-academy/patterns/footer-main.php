<?php
/**
 * Title: Footer: wordmark, address and caps links
 * Slug: mondou-academy/footer-main
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer in four columns: wordmark with address, lab links, studio links and contact with hours; legal row.
 */
?>
<!-- wp:group {"align":"full","className":"mo-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mo-foot"><!-- wp:group {"className":"mo-in mo-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-foot__grid"><!-- wp:group {"className":"mo-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mo-foot__col"><!-- wp:paragraph {"className":"mo-foot__brand"} -->
<p class="mo-foot__brand"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-foot__t"} -->
<p class="mo-foot__t"><?php echo esc_html( mondou_academy_t( 'foot_address' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mo-foot__col"><!-- wp:paragraph {"className":"mo-cap mo-foot__h"} -->
<p class="mo-cap mo-foot__h"><?php echo esc_html( mondou_academy_t( 'foot_labs_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-caps mo-foot__links"} -->
<p class="mo-caps mo-foot__links"><a href="/curriculum/"><?php echo esc_html( mondou_academy_t( 'nav_curriculum' ) ); ?></a><br><a href="/schedule/"><?php echo esc_html( mondou_academy_t( 'nav_schedule' ) ); ?></a><br><a href="/pricing/"><?php echo esc_html( mondou_academy_t( 'nav_pricing' ) ); ?></a><br><a href="/booking/"><?php echo esc_html( mondou_academy_t( 'nav_booking' ) ); ?></a><br><a href="/faq/"><?php echo esc_html( mondou_academy_t( 'nav_faq' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mo-foot__col"><!-- wp:paragraph {"className":"mo-cap mo-foot__h"} -->
<p class="mo-cap mo-foot__h"><?php echo esc_html( mondou_academy_t( 'foot_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-caps mo-foot__links"} -->
<p class="mo-caps mo-foot__links"><a href="/about/"><?php echo esc_html( mondou_academy_t( 'nav_about' ) ); ?></a><br><a href="/mentors/"><?php echo esc_html( mondou_academy_t( 'nav_mentors' ) ); ?></a><br><a href="/stories/"><?php echo esc_html( mondou_academy_t( 'nav_stories' ) ); ?></a><br><a href="/news/"><?php echo esc_html( mondou_academy_t( 'nav_news' ) ); ?></a><br><a href="/newsletter/"><?php echo esc_html( mondou_academy_t( 'nav_waitlist' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( mondou_academy_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mo-foot__col"><!-- wp:paragraph {"className":"mo-cap mo-foot__h"} -->
<p class="mo-cap mo-foot__h"><?php echo esc_html( mondou_academy_t( 'foot_contact_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mo-foot__t"} -->
<p class="mo-foot__t"><?php echo esc_html( mondou_academy_t( 'foot_hours' ) ); ?><br><a href="mailto:hello@mondou-academy.example">hello@mondou-academy.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-in mo-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-foot__base"><!-- wp:paragraph {"className":""} -->
<p class=""><?php echo esc_html( mondou_academy_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":""} -->
<p class=""><a href="/privacy/"><?php echo esc_html( mondou_academy_t( 'nav_privacy' ) ); ?></a> · <a href="/terms/"><?php echo esc_html( mondou_academy_t( 'nav_terms' ) ); ?></a> · <?php echo esc_html( mondou_academy_t( 'foot_legal' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
