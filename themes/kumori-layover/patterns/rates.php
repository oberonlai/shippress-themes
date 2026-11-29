<?php
/**
 * Title: Crew rates: full-width rate list
 * Slug: kumori-layover/rates
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: A six-row rate table across the 960 px container with a nowrap price column, a pipe-separated line of terms and a link to the full rates.
 */
?>
<!-- wp:group {"anchor":"rates","tagName":"section","className":"kl-sec kl-rates-sec","layout":{"type":"default"}} -->
<section id="rates" class="wp-block-group kl-sec kl-rates-sec"><!-- wp:group {"className":"kl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group kl-wrap"><!-- wp:heading {"level":2,"className":"kl-h2"} -->
<h2 class="wp-block-heading kl-h2"><?php echo esc_html( kumori_layover_t( 'rates_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-body kl-rates__intro"} -->
<p class="kl-body kl-rates__intro"><?php echo esc_html( kumori_layover_t( 'rates_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":true,"className":"kl-rates"} -->
<figure class="wp-block-table kl-rates"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( kumori_layover_t( 'rt_h1' ) ); ?></th><th><?php echo esc_html( kumori_layover_t( 'rt_h2' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( kumori_layover_t( 'rt1_n' ) ); ?></td><td><span class="kl-cell-label"><?php echo esc_html( kumori_layover_t( 'rt_price' ) ); ?></span><?php echo esc_html( kumori_layover_t( 'rt1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kumori_layover_t( 'rt2_n' ) ); ?></td><td><span class="kl-cell-label"><?php echo esc_html( kumori_layover_t( 'rt_price' ) ); ?></span><?php echo esc_html( kumori_layover_t( 'rt2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kumori_layover_t( 'rt3_n' ) ); ?></td><td><span class="kl-cell-label"><?php echo esc_html( kumori_layover_t( 'rt_price' ) ); ?></span><?php echo esc_html( kumori_layover_t( 'rt3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kumori_layover_t( 'rt4_n' ) ); ?></td><td><span class="kl-cell-label"><?php echo esc_html( kumori_layover_t( 'rt_price' ) ); ?></span><?php echo esc_html( kumori_layover_t( 'rt4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kumori_layover_t( 'rt5_n' ) ); ?></td><td><span class="kl-cell-label"><?php echo esc_html( kumori_layover_t( 'rt_price' ) ); ?></span><?php echo esc_html( kumori_layover_t( 'rt5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( kumori_layover_t( 'rt6_n' ) ); ?></td><td><span class="kl-cell-label"><?php echo esc_html( kumori_layover_t( 'rt_price' ) ); ?></span><?php echo esc_html( kumori_layover_t( 'rt6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:html -->
<p class="kl-pipes"><span><?php echo esc_html( kumori_layover_t( 'rates_n1' ) ); ?></span><span><?php echo esc_html( kumori_layover_t( 'rates_n2' ) ); ?></span><span><?php echo esc_html( kumori_layover_t( 'rates_n3' ) ); ?></span></p>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"kl-more"} -->
<p class="kl-more"><a href="<?php echo esc_url( home_url( '/crew-rates/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'rates_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
