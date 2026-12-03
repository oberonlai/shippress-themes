<?php
/**
 * Title: Home: FEES opener, price table and red bar
 * Slug: tsutaeru-bureau/front-fees
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Full-bleed ink opener and a white panel holding the six-line price table (nowrap price column, stacked on phones), a note line and a full-width red Send a brief bar.
 */
?>
<!-- wp:group {"className":"tb-feesec","tagName":"section","align":"full","anchor":"fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull tb-feesec">
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":2,"className":"tb-opener__t"} -->
<h2 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'fe_title' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'fe_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-feesec__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-feesec__in tb-in">
<!-- wp:group {"className":"tb-feesec__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-feesec__panel">
<!-- wp:html -->
<table class="tb-fees"><thead><tr><th scope="col"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></th><th scope="col"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></th><th scope="col" class="tb-fees__p"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></th></tr></thead><tbody><tr id="home-fee-1"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe1_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe1_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe1_p' ) ); ?></td></tr><tr id="home-fee-2"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe2_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe2_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe2_p' ) ); ?></td></tr><tr id="home-fee-3"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe3_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe3_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe3_p' ) ); ?></td></tr><tr id="home-fee-4"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe4_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe4_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe4_p' ) ); ?></td></tr><tr id="home-fee-5"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe5_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe5_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe5_p' ) ); ?></td></tr><tr id="home-fee-6" class="tb-fees__hl"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe6_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe6_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe6_p' ) ); ?></td></tr></tbody></table>
<!-- /wp:html --><!-- wp:paragraph {"className":"tb-feesec__note"} -->
<p class="tb-feesec__note"><?php echo esc_html( tsutaeru_bureau_t( 'fe_note' ) ); ?> <a href="<?php echo tsutaeru_bureau_url( '/fees/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'fe_note_link' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'fe_bar' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
