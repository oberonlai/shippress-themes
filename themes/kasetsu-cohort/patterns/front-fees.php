<?php
/**
 * Title: Home: fee table and dates
 * Slug: kasetsu-cohort/front-fees
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Six fees in a ruled table (item, what is included, price; never cut at 800 or 1280, stacks on phones) and three cohort dates.
 */
?>
<!-- wp:group {"className":"kc-sec kc-fees-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-fees-sec" id="fees"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-fees__head","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fees__head"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2 has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'fee_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'fee_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-sub"} -->
<p class="kc-sub"><?php echo esc_html( kasetsu_cohort_t( 'fee_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:table {"className":"kc-fees"} -->
<figure class="wp-block-table kc-fees"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( kasetsu_cohort_t( 'fee_th1' ) ); ?></th><th><?php echo esc_html( kasetsu_cohort_t( 'fee_th2' ) ); ?></th><th><?php echo esc_html( kasetsu_cohort_t( 'fee_th3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee1_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee1_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee2_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee2_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee3_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee3_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee4_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee4_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee5_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee5_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kasetsu_cohort_t( 'fee6_n' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee6_d' ) ); ?></td><td><?php echo esc_html( kasetsu_cohort_t( 'fee6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->
<!-- wp:group {"className":"kc-dates","layout":{"type":"default"}} -->
<div class="wp-block-group kc-dates"><!-- wp:group {"className":"kc-date","layout":{"type":"default"}} -->
<div class="wp-block-group kc-date"><!-- wp:paragraph {"className":"kc-date__n"} -->
<p class="kc-date__n"><?php echo esc_html( kasetsu_cohort_t( 'd1_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-date__w"} -->
<p class="kc-date__w"><?php echo esc_html( kasetsu_cohort_t( 'd1_w' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-date__s"} -->
<p class="kc-date__s"><?php echo esc_html( kasetsu_cohort_t( 'd1_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-date","layout":{"type":"default"}} -->
<div class="wp-block-group kc-date"><!-- wp:paragraph {"className":"kc-date__n"} -->
<p class="kc-date__n"><?php echo esc_html( kasetsu_cohort_t( 'd2_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-date__w"} -->
<p class="kc-date__w"><?php echo esc_html( kasetsu_cohort_t( 'd2_w' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-date__s"} -->
<p class="kc-date__s"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-date","layout":{"type":"default"}} -->
<div class="wp-block-group kc-date"><!-- wp:paragraph {"className":"kc-date__n"} -->
<p class="kc-date__n"><?php echo esc_html( kasetsu_cohort_t( 'd3_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-date__w"} -->
<p class="kc-date__w"><?php echo esc_html( kasetsu_cohort_t( 'd3_w' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-date__s"} -->
<p class="kc-date__s"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-fees__foot","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fees__foot"><!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/formats/"><?php echo esc_html( kasetsu_cohort_t( 'fee_link' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"kc-btns"} -->
<div class="wp-block-buttons kc-btns"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( kasetsu_cohort_t( 'cta_enrol' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
