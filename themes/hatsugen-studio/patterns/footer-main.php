<?php
/**
 * Title: Footer: studio, pages, hours
 * Slug: hatsugen-studio/footer-main
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Near-black footer: three columns (studio and address, pages, hours) and a copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"hs-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hs-foot"><!-- wp:group {"className":"hs-in hs-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-foot__grid"><!-- wp:group {"className":"hs-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group hs-foot__col"><!-- wp:paragraph {"className":"hs-foot__h"} -->
<p class="hs-foot__h"><?php echo esc_html( hatsugen_studio_t( 'foot_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-foot__p"} -->
<p class="hs-foot__p"><?php echo esc_html( hatsugen_studio_t( 'foot_studio' ) ); ?><br><a href="mailto:studio@hatsugen-studio.example">studio@hatsugen-studio.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group hs-foot__col"><!-- wp:paragraph {"className":"hs-foot__h"} -->
<p class="hs-foot__h"><?php echo esc_html( hatsugen_studio_t( 'foot_pages_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-foot__p hs-foot__links"} -->
<p class="hs-foot__p hs-foot__links"><a href="/#day"><?php echo esc_html( hatsugen_studio_t( 'nav_day' ) ); ?></a><br><a href="/#fees"><?php echo esc_html( hatsugen_studio_t( 'nav_fees' ) ); ?></a><br><a href="/#coaches"><?php echo esc_html( hatsugen_studio_t( 'nav_coaches' ) ); ?></a><br><a href="/#faq"><?php echo esc_html( hatsugen_studio_t( 'nav_faq' ) ); ?></a><br><a href="/category/stories/"><?php echo esc_html( hatsugen_studio_t( 'nav_stories' ) ); ?></a><br><a href="/booking/"><?php echo esc_html( hatsugen_studio_t( 'nav_book' ) ); ?></a><br><a href="/newsletter/"><?php echo esc_html( hatsugen_studio_t( 'nav_newsletter' ) ); ?></a><br><a href="/about/"><?php echo esc_html( hatsugen_studio_t( 'pg_about' ) ); ?></a><br><a href="/notes/"><?php echo esc_html( hatsugen_studio_t( 'tpl_notes_h' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( hatsugen_studio_t( 'p_contact_title' ) ); ?></a><br><a href="/privacy/"><?php echo esc_html( hatsugen_studio_t( 'p_privacy_title' ) ); ?></a><br><a href="/terms/"><?php echo esc_html( hatsugen_studio_t( 'p_terms_title' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group hs-foot__col"><!-- wp:paragraph {"className":"hs-foot__h"} -->
<p class="hs-foot__h"><?php echo esc_html( hatsugen_studio_t( 'foot_hours_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-foot__p"} -->
<p class="hs-foot__p"><?php echo esc_html( hatsugen_studio_t( 'foot_hours1' ) ); ?><br><?php echo esc_html( hatsugen_studio_t( 'foot_hours2' ) ); ?><br><?php echo esc_html( hatsugen_studio_t( 'foot_hours3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-in hs-foot__bar","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in hs-foot__bar"><!-- wp:paragraph {"className":"hs-foot__c"} -->
<p class="hs-foot__c"><?php echo esc_html( hatsugen_studio_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
