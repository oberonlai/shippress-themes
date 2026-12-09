<?php
/**
 * Title: Footer: wordmark, address, hours and links
 * Slug: zusetsu-studio/footer-main
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer: wordmark, address, hours, phone and email, link columns and a legal row.
 */
?>
<!-- wp:group {"align":"full","className":"zs-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zs-foot"><!-- wp:group {"className":"zs-foot__in zs-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group zs-foot__in zs-foot__grid"><!-- wp:group {"className":"zs-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group zs-foot__col"><!-- wp:paragraph {"className":"zs-foot__brand"} -->
<p class="zs-foot__brand"><span class="zs-sq-mark" aria-hidden="true"></span><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'foot_address' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'foot_hours' ) ); ?><br><?php echo esc_html( zusetsu_studio_t( 'foot_visits' ) ); ?><br><?php echo esc_html( zusetsu_studio_t( 'foot_closed' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><a href="tel:+004420816630">+00 44 2081 6630</a><br><a href="mailto:studio@zusetsu.example">studio@zusetsu.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group zs-foot__col"><!-- wp:paragraph {"className":"zs-foot__h"} -->
<p class="zs-foot__h"><?php echo esc_html( zusetsu_studio_t( 'foot_work_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-foot__links"} -->
<p class="zs-foot__links"><a href="/cases/"><?php echo esc_html( zusetsu_studio_t( 'nav_cases' ) ); ?></a><br><a href="/services/"><?php echo esc_html( zusetsu_studio_t( 'nav_services' ) ); ?></a><br><a href="/process/"><?php echo esc_html( zusetsu_studio_t( 'nav_process' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( zusetsu_studio_t( 'nav_fees' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group zs-foot__col"><!-- wp:paragraph {"className":"zs-foot__h"} -->
<p class="zs-foot__h"><?php echo esc_html( zusetsu_studio_t( 'foot_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-foot__links"} -->
<p class="zs-foot__links"><a href="/about/"><?php echo esc_html( zusetsu_studio_t( 'nav_studio' ) ); ?></a><br><a href="/team/"><?php echo esc_html( zusetsu_studio_t( 'nav_team' ) ); ?></a><br><a href="/notes/"><?php echo esc_html( zusetsu_studio_t( 'nav_notes' ) ); ?></a><br><a href="/newsletter/"><?php echo esc_html( zusetsu_studio_t( 'nav_newsletter' ) ); ?></a><br><a href="/faq/"><?php echo esc_html( zusetsu_studio_t( 'nav_faq' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( zusetsu_studio_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-foot__in zs-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group zs-foot__in zs-foot__base"><!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'foot_legal' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
