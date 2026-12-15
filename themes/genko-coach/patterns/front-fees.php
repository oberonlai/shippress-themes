<?php
/**
 * Title: Home: fees
 * Slug: genko-coach/front-fees
 * Categories: genko-coach
 * Keywords: fees, price table
 * Viewport Width: 1440
 * Description: An ochre label, the heading and the full six-row fee table, then one note line and the single action.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"fees","className":"gk-sec gk-fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull gk-sec gk-fees"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'lbl_fees' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'fees_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":true,"className":"gk-feetable"} -->
<figure class="wp-block-table gk-feetable"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( genko_coach_t( 'fee_th1' ) ); ?></th><th><?php echo esc_html( genko_coach_t( 'fee_th2' ) ); ?></th><th><?php echo esc_html( genko_coach_t( 'fee_th3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( genko_coach_t( 'fee1_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee1_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee2_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee2_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee3_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee3_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee4_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee4_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee5_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee5_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( genko_coach_t( 'fee6_s' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee6_l' ) ); ?></td><td><?php echo esc_html( genko_coach_t( 'fee6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:group {"className":"gk-feenote","layout":{"type":"default"}} -->
<div class="wp-block-group gk-feenote"><!-- wp:paragraph {"className":"gk-small"} -->
<p class="gk-small"><?php echo esc_html( genko_coach_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-textlink"} -->
<p class="gk-textlink"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta_arrow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
