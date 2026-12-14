<?php
/**
 * Title: Home: cobalt enrol band
 * Slug: kasetsu-cohort/front-enrol
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Inset cobalt band with r40 corners: headline, the four enrol steps and a white solid button with a white outline button.
 */
?>
<!-- wp:group {"className":"kc-sec kc-sec--enrol","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--enrol" id="enrol"><!-- wp:group {"className":"kc-enrol","layout":{"type":"default"}} -->
<div class="wp-block-group kc-enrol"><!-- wp:group {"className":"kc-enrol__l","layout":{"type":"default"}} -->
<div class="wp-block-group kc-enrol__l"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-h2--w"} -->
<h2 class="wp-block-heading kc-h2 kc-h2--w has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'en_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-enrol__p"} -->
<p class="kc-enrol__p"><?php echo esc_html( kasetsu_cohort_t( 'en_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"ordered":true,"className":"kc-steps"} -->
<ol class="wp-block-list kc-steps"><!-- wp:list-item -->
<li><?php echo esc_html( kasetsu_cohort_t( 'en_s1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( kasetsu_cohort_t( 'en_s2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( kasetsu_cohort_t( 'en_s3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( kasetsu_cohort_t( 'en_s4' ) ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-enrol__r","layout":{"type":"default"}} -->
<div class="wp-block-group kc-enrol__r"><!-- wp:buttons {"className":"kc-btns kc-btns--col"} -->
<div class="wp-block-buttons kc-btns kc-btns--col"><!-- wp:button {"className":"kc-btn kc-btn--white"} -->
<div class="wp-block-button kc-btn kc-btn--white"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( kasetsu_cohort_t( 'cta_enrol' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"kc-btn kc-btn--ghost"} -->
<div class="wp-block-button kc-btn kc-btn--ghost"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( kasetsu_cohort_t( 'en_talk' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
