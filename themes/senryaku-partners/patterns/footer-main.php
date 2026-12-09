<?php
/**
 * Title: Footer: address, sprint desk hours, links and contact
 * Slug: senryaku-partners/footer-main
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Panel-grey footer in four columns (wordmark and address, sprint desk hours, page links, emails and phone) with an ink copyright strip, plus the fixed "Ask the sprint desk" pill.
 */
?>
<!-- wp:group {"align":"full","className":"sk-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-foot"><!-- wp:group {"className":"sk-foot__in sk-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__in sk-foot__grid"><!-- wp:group {"className":"sk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__col"><!-- wp:html -->
<p class="sk-foot__brand"><svg class="sk-mark" width="18" height="18" viewBox="0 0 18 18" aria-hidden="true" focusable="false"><path d="M0 0h18v18H0z" fill="#14141A"/><path d="M12 0h6v18H6z" fill="#E34234"/></svg><span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span></p>
<!-- /wp:html --><!-- wp:paragraph -->
<p><?php echo senryaku_partners_lines( 'foot_address' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__col"><!-- wp:paragraph {"className":"sk-foot__h"} -->
<p class="sk-foot__h"><?php echo esc_html( senryaku_partners_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo senryaku_partners_lines( 'foot_hours' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__col"><!-- wp:paragraph {"className":"sk-foot__h"} -->
<p class="sk-foot__h"><?php echo esc_html( senryaku_partners_t( 'foot_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-foot__links"} -->
<p class="sk-foot__links"><a href="/about/"><?php echo esc_html( senryaku_partners_t( 'nav_about' ) ); ?></a><br><a href="/sprint/"><?php echo esc_html( senryaku_partners_t( 'nav_sprint' ) ); ?></a><br><a href="/cases/"><?php echo esc_html( senryaku_partners_t( 'nav_cases' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( senryaku_partners_t( 'nav_fees' ) ); ?></a><br><a href="/updates/"><?php echo esc_html( senryaku_partners_t( 'nav_updates' ) ); ?></a><br><a href="/waitlist/"><?php echo esc_html( senryaku_partners_t( 'nav_waitlist' ) ); ?></a><br><a href="/book/"><?php echo esc_html( senryaku_partners_t( 'nav_book' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( senryaku_partners_t( 'nav_contact' ) ); ?></a><br><a href="/privacy/"><?php echo esc_html( senryaku_partners_t( 'nav_privacy' ) ); ?></a><br><a href="/terms/"><?php echo esc_html( senryaku_partners_t( 'nav_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__col"><!-- wp:paragraph {"className":"sk-foot__h"} -->
<p class="sk-foot__h"><?php echo esc_html( senryaku_partners_t( 'foot_legal_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'foot_sprints' ) ); ?><br><a href="mailto:sprints@senryaku-partners.example">sprints@senryaku-partners.example</a><br><?php echo esc_html( senryaku_partners_t( 'foot_hello' ) ); ?><br><a href="mailto:hello@senryaku-partners.example">hello@senryaku-partners.example</a><br><a href="tel:+003055501427">+00 30 5550 1427</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__base"><!-- wp:paragraph {"className":"sk-foot__copy"} -->
<p class="sk-foot__copy"><?php echo esc_html( senryaku_partners_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sk-pill"} -->
<p class="sk-pill"><a href="/contact/"><?php echo esc_html( senryaku_partners_t( 'pill' ) ); ?></a></p>
<!-- /wp:paragraph -->
