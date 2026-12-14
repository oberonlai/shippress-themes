<?php
/**
 * Title: Home: fee ledger
 * Slug: shanai-academy/front-fees
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ruled ledger of six fees: item, what is included, price (never cut at 800 or 1280; stacks on phones).
 */
?>
<!-- wp:group {"className":"sa-sec sa-fees-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-fees-sec" id="fees"><!-- wp:group {"className":"sa-in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in"><!-- wp:group {"className":"sa-fees__head","layout":{"type":"default"}} -->
<div class="wp-block-group sa-fees__head"><!-- wp:heading {"level":2,"className":"sa-h2"} -->
<h2 class="wp-block-heading sa-h2"><?php echo esc_html( shanai_academy_t( 'fee_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-sub"} -->
<p class="sa-sub"><?php echo esc_html( shanai_academy_t( 'fee_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:table {"className":"sa-fees"} -->
<figure class="wp-block-table sa-fees"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( shanai_academy_t( 'fee_th1' ) ); ?></th><th><?php echo esc_html( shanai_academy_t( 'fee_th2' ) ); ?></th><th class="sa-price"><?php echo esc_html( shanai_academy_t( 'fee_th3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( shanai_academy_t( 'fee1_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee1_d' ) ); ?></td><td class="sa-price"><?php echo esc_html( shanai_academy_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee2_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee2_d' ) ); ?></td><td class="sa-price"><?php echo esc_html( shanai_academy_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee3_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee3_d' ) ); ?></td><td class="sa-price"><?php echo esc_html( shanai_academy_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee4_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee4_d' ) ); ?></td><td class="sa-price"><?php echo esc_html( shanai_academy_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee5_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee5_d' ) ); ?></td><td class="sa-price"><?php echo esc_html( shanai_academy_t( 'fee5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee6_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee6_d' ) ); ?></td><td class="sa-price"><?php echo esc_html( shanai_academy_t( 'fee6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"sa-link"} -->
<p class="sa-link"><a href="/fees/"><?php echo esc_html( shanai_academy_t( 'fee_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
