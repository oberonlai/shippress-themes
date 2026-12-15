<?php
/**
 * Title: Footer: studio, pages, journal, letter
 * Slug: mihari-photograph/footer-main
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: Paper footer with a hairline top: studio address and hours, pages, journal categories and a link to the plate letter (link only, no form), copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"mp-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mp-foot"><!-- wp:group {"className":"mp-in mp-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-foot__grid"><!-- wp:group {"className":"mp-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mp-foot__col"><!-- wp:paragraph {"className":"mp-foot__h"} -->
<p class="mp-foot__h"><?php echo esc_html( mihari_photograph_t( 'foot_studio_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-foot__p"} -->
<p class="mp-foot__p"><?php echo esc_html( mihari_photograph_t( 'foot_studio' ) ); ?><br><?php echo esc_html( mihari_photograph_t( 'foot_hours' ) ); ?><br><a href="mailto:studio@mihari-photograph.example">studio@mihari-photograph.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mp-foot__col"><!-- wp:paragraph {"className":"mp-foot__h"} -->
<p class="mp-foot__h"><?php echo esc_html( mihari_photograph_t( 'foot_pages_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-foot__p mp-foot__links"} -->
<p class="mp-foot__p mp-foot__links"><a href="/work/"><?php echo esc_html( mihari_photograph_t( 'nav_work' ) ); ?></a><br><a href="/process/"><?php echo esc_html( mihari_photograph_t( 'nav_process' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( mihari_photograph_t( 'nav_fees' ) ); ?></a><br><a href="/licensing/"><?php echo esc_html( mihari_photograph_t( 'pg_licensing' ) ); ?></a><br><a href="/about/"><?php echo esc_html( mihari_photograph_t( 'nav_about' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( mihari_photograph_t( 'pg_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mp-foot__col"><!-- wp:paragraph {"className":"mp-foot__h"} -->
<p class="mp-foot__h"><?php echo esc_html( mihari_photograph_t( 'foot_journal_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-foot__p mp-foot__links"} -->
<p class="mp-foot__p mp-foot__links"><a href="/journal/"><?php echo esc_html( mihari_photograph_t( 'nav_journal' ) ); ?></a><br><a href="/category/case-stories/"><?php echo esc_html( mihari_photograph_t( 'foot_cat1' ) ); ?></a><br><a href="/category/field-notes/"><?php echo esc_html( mihari_photograph_t( 'foot_cat2' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group mp-foot__col"><!-- wp:paragraph {"className":"mp-foot__h"} -->
<p class="mp-foot__h"><?php echo esc_html( mihari_photograph_t( 'foot_letter_h' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-foot__p"} -->
<p class="mp-foot__p"><?php echo esc_html( mihari_photograph_t( 'foot_letter' ) ); ?><br><a href="/newsletter/"><?php echo esc_html( mihari_photograph_t( 'foot_letter_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-foot__bar","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-foot__bar"><!-- wp:paragraph {"className":"mp-foot__c"} -->
<p class="mp-foot__c"><?php echo esc_html( mihari_photograph_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="mp-top" href="#top" aria-label="<?php echo mihari_photograph_a( 'a_top' ); ?>"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M12 5v14M5 12l7-7 7 7" fill="none" stroke="currentColor" stroke-width="1"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
