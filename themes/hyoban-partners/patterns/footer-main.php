<?php
/**
 * Title: Footer: ink, wordmark, links, studio and waitlist
 * Slug: hyoban-partners/footer-main
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer with the wordmark, two link columns, the studio address and hours, and the legal line.
 */
?>
<!-- wp:group {"className":"hp-foot","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hp-foot"><!-- wp:group {"className":"hp-in hp-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in hp-foot__grid"><!-- wp:group {"className":"hp-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group hp-foot__col"><!-- wp:paragraph {"className":"hp-foot__mark"} -->
<p class="hp-foot__mark"><?php echo esc_html( hyoban_partners_t( 'wm' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-foot__t"} -->
<p class="hp-foot__t"><?php echo esc_html( hyoban_partners_t( 'foot_blurb' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group hp-foot__col"><!-- wp:paragraph {"className":"hp-foot__h"} -->
<p class="hp-foot__h"><?php echo esc_html( hyoban_partners_t( 'foot_h1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-foot__links"} -->
<p class="hp-foot__links"><a href="/#session"><?php echo esc_html( hyoban_partners_t( 'nav_session' ) ); ?></a><br><a href="/#tiers"><?php echo esc_html( hyoban_partners_t( 'nav_tiers' ) ); ?></a><br><a href="/#calendar"><?php echo esc_html( hyoban_partners_t( 'nav_calendar' ) ); ?></a><br><a href="/#fees"><?php echo esc_html( hyoban_partners_t( 'nav_fees' ) ); ?></a><br><a href="/#faq"><?php echo esc_html( hyoban_partners_t( 'nav_faq' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group hp-foot__col"><!-- wp:paragraph {"className":"hp-foot__h"} -->
<p class="hp-foot__h"><?php echo esc_html( hyoban_partners_t( 'foot_h2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-foot__links"} -->
<p class="hp-foot__links"><a href="/about/"><?php echo esc_html( hyoban_partners_t( 'nav_about' ) ); ?></a><br><a href="/notes/"><?php echo esc_html( hyoban_partners_t( 'nav_notes' ) ); ?></a><br><a href="/waitlist/"><?php echo esc_html( hyoban_partners_t( 'nav_waitlist' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( hyoban_partners_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group hp-foot__col"><!-- wp:paragraph {"className":"hp-foot__h"} -->
<p class="hp-foot__h"><?php echo esc_html( hyoban_partners_t( 'foot_h3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-foot__t"} -->
<p class="hp-foot__t"><?php echo esc_html( hyoban_partners_t( 'foot_addr' ) ); ?><br><?php echo esc_html( hyoban_partners_t( 'foot_hours' ) ); ?><br><?php echo esc_html( hyoban_partners_t( 'foot_sessions' ) ); ?><br><a href="mailto:hello@hyoban-partners.example">hello@hyoban-partners.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-in hp-foot__legal","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in hp-foot__legal"><!-- wp:paragraph {"className":"hp-foot__c"} -->
<p class="hp-foot__c"><?php echo esc_html( hyoban_partners_t( 'foot_copy' ) ); ?> <a href="/privacy/"><?php echo esc_html( hyoban_partners_t( 'nav_privacy' ) ); ?></a> · <a href="/terms/"><?php echo esc_html( hyoban_partners_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
