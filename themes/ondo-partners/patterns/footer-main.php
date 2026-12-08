<?php
/**
 * Title: Footer: address, hours, links and contact
 * Slug: ondo-partners/footer-main
 * Categories: ondo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer in four columns: wordmark and address, opening hours, the page links and the email addresses and phone, with a copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"on-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull on-foot"><!-- wp:group {"className":"on-foot__in on-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group on-foot__in on-foot__grid"><!-- wp:group {"className":"on-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group on-foot__col"><!-- wp:html -->
<p class="on-foot__brand"><svg class="on-mark" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M2 3h5l5 8h4" stroke-linejoin="round" stroke-linecap="butt"/><circle cx="17.5" cy="11" r="1.5" fill="currentColor" stroke="none"/></svg><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></p>
<!-- /wp:html --><!-- wp:paragraph -->
<p><?php echo ondo_partners_lines( 'foot_address' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group on-foot__col"><!-- wp:paragraph {"className":"on-foot__h"} -->
<p class="on-foot__h"><?php echo esc_html( ondo_partners_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo ondo_partners_lines( 'foot_hours' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group on-foot__col"><!-- wp:paragraph {"className":"on-foot__h"} -->
<p class="on-foot__h"><?php echo esc_html( ondo_partners_t( 'foot_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-foot__links"} -->
<p class="on-foot__links"><a href="/services/"><?php echo esc_html( ondo_partners_t( 'nav_services' ) ); ?></a><br><a href="/approach/"><?php echo esc_html( ondo_partners_t( 'nav_approach' ) ); ?></a><br><a href="/ledger/"><?php echo esc_html( ondo_partners_t( 'nav_ledger' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( ondo_partners_t( 'nav_fees' ) ); ?></a><br><a href="/cases/"><?php echo esc_html( ondo_partners_t( 'nav_cases' ) ); ?></a><br><a href="/about/"><?php echo esc_html( ondo_partners_t( 'nav_about' ) ); ?></a><br><a href="/people/"><?php echo esc_html( ondo_partners_t( 'nav_people' ) ); ?></a><br><a href="/journal/"><?php echo esc_html( ondo_partners_t( 'nav_journal' ) ); ?></a><br><a href="/newsletter/"><?php echo esc_html( ondo_partners_t( 'nav_newsletter' ) ); ?></a><br><a href="/commission/"><?php echo esc_html( ondo_partners_t( 'cta_commission' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( ondo_partners_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group on-foot__col"><!-- wp:paragraph {"className":"on-foot__h"} -->
<p class="on-foot__h"><?php echo esc_html( ondo_partners_t( 'foot_write_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'foot_desk' ) ); ?><br><a href="mailto:desk@ondo-partners.example">desk@ondo-partners.example</a><br><?php echo esc_html( ondo_partners_t( 'foot_review' ) ); ?><br><a href="mailto:review@ondo-partners.example">review@ondo-partners.example</a><br><a href="tel:+003155501742">+00 31 5550 1742</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-foot__in on-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group on-foot__in on-foot__base"><!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
