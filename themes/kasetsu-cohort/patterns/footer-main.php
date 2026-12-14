<?php
/**
 * Title: Footer: address, link columns and the newsletter line
 * Slug: kasetsu-cohort/footer-main
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Deep navy footer: wordmark, address and hours, two link columns, a small newsletter slot and the legal row.
 */
?>
<!-- wp:group {"className":"kc-foot","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kc-foot"><!-- wp:group {"className":"kc-in kc-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-foot__in"><!-- wp:group {"className":"kc-foot__brand","layout":{"type":"default"}} -->
<div class="wp-block-group kc-foot__brand"><!-- wp:paragraph {"className":"kc-foot__wm"} -->
<p class="kc-foot__wm"><?php echo esc_html( kasetsu_cohort_t( 'wm' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-foot__t"} -->
<p class="kc-foot__t"><?php echo esc_html( kasetsu_cohort_t( 'foot_addr' ) ); ?><br><?php echo esc_html( kasetsu_cohort_t( 'foot_hours' ) ); ?><br><a href="mailto:hello@kasetsu-cohort.example">hello@kasetsu-cohort.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kc-foot__col"><!-- wp:paragraph {"className":"kc-foot__h"} -->
<p class="kc-foot__h"><?php echo esc_html( kasetsu_cohort_t( 'fh_course' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-foot__links"} -->
<p class="kc-foot__links"><a href="/the-arc/"><?php echo esc_html( kasetsu_cohort_t( 'fl_arc' ) ); ?></a><br><a href="/tracks/"><?php echo esc_html( kasetsu_cohort_t( 'fl_tracks' ) ); ?></a><br><a href="/formats/"><?php echo esc_html( kasetsu_cohort_t( 'fl_formats' ) ); ?></a><br><a href="/fees/"><?php echo esc_html( kasetsu_cohort_t( 'fl_fees' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group kc-foot__col"><!-- wp:paragraph {"className":"kc-foot__h"} -->
<p class="kc-foot__h"><?php echo esc_html( kasetsu_cohort_t( 'fh_school' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-foot__links"} -->
<p class="kc-foot__links"><a href="/about/"><?php echo esc_html( kasetsu_cohort_t( 'fl_about' ) ); ?></a><br><a href="/readouts/"><?php echo esc_html( kasetsu_cohort_t( 'fl_readouts' ) ); ?></a><br><a href="/journal/"><?php echo esc_html( kasetsu_cohort_t( 'fl_journal' ) ); ?></a><br><a href="/contact/"><?php echo esc_html( kasetsu_cohort_t( 'fl_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-foot__col kc-foot__news","layout":{"type":"default"}} -->
<div class="wp-block-group kc-foot__col kc-foot__news"><!-- wp:paragraph {"className":"kc-foot__h"} -->
<p class="kc-foot__h"><?php echo esc_html( kasetsu_cohort_t( 'fh_letter' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-foot__links"} -->
<p class="kc-foot__links"><a href="/newsletter/"><?php echo esc_html( kasetsu_cohort_t( 'forms_subscribe' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-in kc-foot__legal","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-foot__legal"><!-- wp:paragraph {"className":"kc-foot__c"} -->
<p class="kc-foot__c"><?php echo esc_html( kasetsu_cohort_t( 'foot_copy' ) ); ?> <a href="/privacy/"><?php echo esc_html( kasetsu_cohort_t( 'fl_privacy' ) ); ?></a> · <a href="/terms/"><?php echo esc_html( kasetsu_cohort_t( 'fl_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
