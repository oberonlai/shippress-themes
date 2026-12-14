<?php
/**
 * Title: Footer: address, hours, links and the giant wordmark
 * Slug: mihon-studio/footer-main
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Near-black footer: meta line top-right, four columns, the studio name set giant low-left and a copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"mh-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mh-foot"><!-- wp:group {"className":"mh-foot__in mh-foot__top","layout":{"type":"default"}} -->
<div class="wp-block-group mh-foot__in mh-foot__top"><!-- wp:paragraph {"className":"mh-meta"} -->
<p class="mh-meta"><?php echo esc_html( mihon_studio_t( 'foot_meta' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-foot__in mh-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mh-foot__in mh-foot__grid"><!-- wp:group {"className":"mh-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mh-foot__col"><!-- wp:paragraph {"className":"mh-foot__h"} -->
<p class="mh-foot__h"><?php echo esc_html( mihon_studio_t( 'foot_addr_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-foot__p"} -->
<p class="mh-foot__p"><?php echo esc_html( mihon_studio_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mh-foot__col"><!-- wp:paragraph {"className":"mh-foot__h"} -->
<p class="mh-foot__h"><?php echo esc_html( mihon_studio_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-foot__p"} -->
<p class="mh-foot__p"><?php echo esc_html( mihon_studio_t( 'foot_hours' ) ); ?><br><?php echo esc_html( mihon_studio_t( 'foot_audits' ) ); ?><br><?php echo esc_html( mihon_studio_t( 'foot_visits' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mh-foot__col"><!-- wp:paragraph {"className":"mh-foot__h"} -->
<p class="mh-foot__h"><?php echo esc_html( mihon_studio_t( 'foot_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-foot__p mh-foot__links"} -->
<p class="mh-foot__p mh-foot__links"><a href="/work/"><?php echo esc_html( mihon_studio_t( 'nav_work' ) ); ?></a><br><a href="/services/"><?php echo esc_html( mihon_studio_t( 'nav_services' ) ); ?></a><br><a href="/method/"><?php echo esc_html( mihon_studio_t( 'nav_method' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( mihon_studio_t( 'nav_fees' ) ); ?></a><br><a href="/studio/"><?php echo esc_html( mihon_studio_t( 'nav_studio' ) ); ?></a><br><a href="/people/"><?php echo esc_html( mihon_studio_t( 'nav_people' ) ); ?></a><br><a href="/journal/"><?php echo esc_html( mihon_studio_t( 'nav_journal' ) ); ?></a><br><a href="/newsletter/"><?php echo esc_html( mihon_studio_t( 'nav_newsletter' ) ); ?></a><br><a href="/commission/"><?php echo esc_html( mihon_studio_t( 'nav_commission' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( mihon_studio_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mh-foot__col"><!-- wp:paragraph {"className":"mh-foot__h"} -->
<p class="mh-foot__h"><?php echo esc_html( mihon_studio_t( 'foot_write_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-foot__p"} -->
<p class="mh-foot__p"><a href="mailto:studio@mihon-studio.example">studio@mihon-studio.example</a><br><a href="mailto:commission@mihon-studio.example">commission@mihon-studio.example</a><br><a href="tel:+00207946042">+00 20 7946 0842</a><br><?php echo esc_html( mihon_studio_t( 'foot_tram' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-foot__in mh-foot__word","layout":{"type":"default"}} -->
<div class="wp-block-group mh-foot__in mh-foot__word"><!-- wp:html -->
<p class="mh-foot__mark" aria-hidden="true"><?php echo esc_html( mihon_studio_t( 'foot_mark' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-foot__in mh-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group mh-foot__in mh-foot__base"><!-- wp:paragraph {"className":"mh-meta"} -->
<p class="mh-meta"><?php echo esc_html( mihon_studio_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
