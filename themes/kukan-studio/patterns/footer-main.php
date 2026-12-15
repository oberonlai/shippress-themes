<?php
/**
 * Title: Footer: studio, pages, hours
 * Slug: kukan-studio/footer-main
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Night footer: three columns (studio and address, pages, hours), copyright line and a round back-to-top button.
 */
?>
<!-- wp:group {"align":"full","className":"kk-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-foot"><!-- wp:group {"className":"kk-in kk-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-foot__grid"><!-- wp:group {"className":"kk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__col"><!-- wp:paragraph {"className":"kk-foot__h"} -->
<p class="kk-foot__h"><?php echo esc_html( kukan_studio_t( 'foot_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-foot__p"} -->
<p class="kk-foot__p"><?php echo esc_html( kukan_studio_t( 'foot_studio' ) ); ?><br><a href="mailto:walk@kukan-studio.example">walk@kukan-studio.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__col"><!-- wp:paragraph {"className":"kk-foot__h"} -->
<p class="kk-foot__h"><?php echo esc_html( kukan_studio_t( 'foot_pages_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-foot__p kk-foot__links"} -->
<p class="kk-foot__p kk-foot__links"><a href="/about/"><?php echo esc_html( kukan_studio_t( 'pg_about' ) ); ?></a><br><a href="/sites/"><?php echo esc_html( kukan_studio_t( 'nav_sites' ) ); ?></a><br><a href="/fixtures/"><?php echo esc_html( kukan_studio_t( 'nav_fixtures' ) ); ?></a><br><a href="/people/"><?php echo esc_html( kukan_studio_t( 'pg_people' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( kukan_studio_t( 'nav_fees' ) ); ?></a><br><a href="/faq/"><?php echo esc_html( kukan_studio_t( 'nav_faq' ) ); ?></a><br><a href="/notes/"><?php echo esc_html( kukan_studio_t( 'nav_notes' ) ); ?></a><br><a href="/newsletter/"><?php echo esc_html( kukan_studio_t( 'pg_newsletter' ) ); ?></a><br><a href="/privacy/"><?php echo esc_html( kukan_studio_t( 'pg_privacy' ) ); ?></a><br><a href="/terms/"><?php echo esc_html( kukan_studio_t( 'pg_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kk-foot__col"><!-- wp:paragraph {"className":"kk-foot__h"} -->
<p class="kk-foot__h"><?php echo esc_html( kukan_studio_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-foot__p"} -->
<p class="kk-foot__p"><?php echo esc_html( kukan_studio_t( 'foot_hours1' ) ); ?><br><?php echo esc_html( kukan_studio_t( 'foot_hours2' ) ); ?><br><?php echo esc_html( kukan_studio_t( 'foot_hours3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-in kk-foot__bar","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-foot__bar"><!-- wp:paragraph {"className":"kk-foot__c"} -->
<p class="kk-foot__c"><?php echo esc_html( kukan_studio_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="kk-top" href="#top" aria-label="<?php echo kukan_studio_a( 'a_top' ); ?>"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M12 6l8 12H4z" fill="currentColor"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
