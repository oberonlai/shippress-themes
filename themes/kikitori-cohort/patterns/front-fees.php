<?php
/**
 * Title: Home: fees
 * Slug: kikitori-cohort/front-fees
 * Categories: kikitori-cohort
 * Keywords: home
 * Viewport Width: 1440
 * Description: A four-row price list as a real table: seat, what it includes, price (never clipped, stacks on mobile).
 */
?>
<!-- wp:group {"className":"kc-sec kc-fees-sec","tagName":"section","align":"full","anchor":"fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull kc-sec kc-fees-sec"><!-- wp:group {"className":"kc-wide ","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide "><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'fees_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kikitori_cohort_t( 'fees_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<table class="kc-fees"><thead><tr><th scope="col"><?php echo esc_html( kikitori_cohort_t( 'fees_c1' ) ); ?></th><th scope="col"><?php echo esc_html( kikitori_cohort_t( 'fees_c2' ) ); ?></th><th scope="col"><?php echo esc_html( kikitori_cohort_t( 'fees_c3' ) ); ?></th></tr></thead><tbody><tr><th scope="row"><?php echo esc_html( kikitori_cohort_t( 'fee1_n' ) ); ?></th><td><?php echo esc_html( kikitori_cohort_t( 'fee1_d' ) ); ?></td><td class="kc-fees__p"><?php echo esc_html( kikitori_cohort_t( 'fee1_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( kikitori_cohort_t( 'fee2_n' ) ); ?></th><td><?php echo esc_html( kikitori_cohort_t( 'fee2_d' ) ); ?></td><td class="kc-fees__p"><?php echo esc_html( kikitori_cohort_t( 'fee2_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( kikitori_cohort_t( 'fee3_n' ) ); ?></th><td><?php echo esc_html( kikitori_cohort_t( 'fee3_d' ) ); ?></td><td class="kc-fees__p"><?php echo esc_html( kikitori_cohort_t( 'fee3_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( kikitori_cohort_t( 'fee4_n' ) ); ?></th><td><?php echo esc_html( kikitori_cohort_t( 'fee4_d' ) ); ?></td><td class="kc-fees__p"><?php echo esc_html( kikitori_cohort_t( 'fee4_p' ) ); ?></td></tr></tbody></table>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->