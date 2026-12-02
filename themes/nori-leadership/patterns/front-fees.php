<?php
/**
 * Title: Home: programmes and fees
 * Slug: nori-leadership/front-fees
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Home: four-row price table
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"nl-sec nl-fees","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nl-sec nl-fees"><!-- wp:group {"className":"nl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap"><!-- wp:group {"className":"nl-chips","layout":{"type":"default"}} -->
<div class="wp-block-group nl-chips"><!-- wp:paragraph {"className":"nl-chip nl-chip--pale"} -->
<p class="nl-chip nl-chip--pale"><?php echo esc_html( nori_leadership_t( 'fee_c1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-chip nl-chip--ink"} -->
<p class="nl-chip nl-chip--ink"><?php echo esc_html( nori_leadership_t( 'fee_c2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":2,"className":"nl-h2 nl-h2--solo sp-reveal sp-reveal--up nl-rise"} -->
<h2 class="wp-block-heading nl-h2 nl-h2--solo sp-reveal sp-reveal--up nl-rise"><?php echo esc_html( nori_leadership_t( 'fee_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<figure class="wp-block-table nl-prices"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( nori_leadership_t( 'fee_th1' ) ); ?></th><th><?php echo esc_html( nori_leadership_t( 'fee_th2' ) ); ?></th><th class="nl-prices__p"><?php echo esc_html( nori_leadership_t( 'fee_th3' ) ); ?></th></tr></thead><tbody><tr><td class="nl-prices__n"><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th1' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee1_n' ) ); ?></td><td><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th2' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee1_d' ) ); ?></td><td class="nl-prices__p"><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th3' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee1_p' ) ); ?></td></tr><tr><td class="nl-prices__n"><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th1' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee2_n' ) ); ?></td><td><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th2' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee2_d' ) ); ?></td><td class="nl-prices__p"><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th3' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee2_p' ) ); ?></td></tr><tr><td class="nl-prices__n"><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th1' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee3_n' ) ); ?></td><td><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th2' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee3_d' ) ); ?></td><td class="nl-prices__p"><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th3' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee3_p' ) ); ?></td></tr><tr><td class="nl-prices__n"><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th1' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee4_n' ) ); ?></td><td><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th2' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee4_d' ) ); ?></td><td class="nl-prices__p"><strong class="nl-cell-label"><?php echo esc_html( nori_leadership_t( 'fee_th3' ) ); ?></strong> <?php echo esc_html( nori_leadership_t( 'fee4_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:html -->

<!-- wp:group {"className":"nl-fee-foot","layout":{"type":"default"}} -->
<div class="wp-block-group nl-fee-foot"><!-- wp:paragraph {"className":"nl-fee-note"} -->
<p class="nl-fee-note"><?php echo esc_html( nori_leadership_t( 'fee_note' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-textlink"} -->
<p class="nl-textlink"><a href="<?php echo nori_leadership_url( '/fees/' ); ?>"><?php echo esc_html( nori_leadership_t( 'fee_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
