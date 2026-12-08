<?php
/**
 * Title: Footer: address, hours, links and contact
 * Slug: aida-counsel/footer-main
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Deepest-ground footer in four columns under a full-width hairline: wordmark and address, opening hours, the page links and the two email addresses, with a copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"ac-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ac-foot"><!-- wp:group {"className":"ac-foot__in ac-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ac-foot__in ac-foot__grid"><!-- wp:group {"className":"ac-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ac-foot__col"><!-- wp:paragraph {"className":"ac-foot__brand"} -->
<p class="ac-foot__brand"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo aida_counsel_lines( 'foot_address' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ac-foot__col"><!-- wp:paragraph {"className":"ac-foot__h"} -->
<p class="ac-foot__h"><?php echo esc_html( aida_counsel_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo aida_counsel_lines( 'foot_hours' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ac-foot__col"><!-- wp:paragraph {"className":"ac-foot__h"} -->
<p class="ac-foot__h"><?php echo esc_html( aida_counsel_t( 'foot_links_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-foot__links"} -->
<p class="ac-foot__links"><a href="/method/"><?php echo esc_html( aida_counsel_t( 'nav_method' ) ); ?></a><br><a href="/casebook/"><?php echo esc_html( aida_counsel_t( 'nav_casebook' ) ); ?></a><br><a href="/engagements/"><?php echo esc_html( aida_counsel_t( 'nav_engagements' ) ); ?></a><br><a href="/about/"><?php echo esc_html( aida_counsel_t( 'nav_about' ) ); ?></a><br><a href="/notes/"><?php echo esc_html( aida_counsel_t( 'nav_notes' ) ); ?></a><br><a href="/faq/"><?php echo esc_html( aida_counsel_t( 'nav_faq' ) ); ?></a><br><a href="/letters/"><?php echo esc_html( aida_counsel_t( 'nav_letters' ) ); ?></a><br><a href="/prep-call/"><?php echo esc_html( aida_counsel_t( 'cta_book' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( aida_counsel_t( 'nav_contact' ) ); ?></a><br><a href="/privacy/"><?php echo esc_html( aida_counsel_t( 'nav_privacy' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ac-foot__col"><!-- wp:paragraph {"className":"ac-foot__h"} -->
<p class="ac-foot__h"><?php echo esc_html( aida_counsel_t( 'foot_write_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( aida_counsel_t( 'foot_desk' ) ); ?><br><a href="mailto:desk@aida-counsel.example">desk@aida-counsel.example</a><br><?php echo esc_html( aida_counsel_t( 'foot_prep' ) ); ?><br><a href="mailto:prep@aida-counsel.example">prep@aida-counsel.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-foot__in ac-foot__base","layout":{"type":"default"}} -->
<div class="wp-block-group ac-foot__in ac-foot__base"><!-- wp:paragraph -->
<p><?php echo esc_html( aida_counsel_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
