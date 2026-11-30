<?php
/**
 * Title: Home: early-access terms
 * Slug: tejun-check/front-terms
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: White sheet holding the six early-access prices in a full-width table that stacks on small screens, plus two tick rows.
 */
?>
<!-- wp:group {"className":"tj-terms","tagName":"section","align":"full","anchor":"terms","layout":{"type":"default"}} -->
<section id="terms" class="wp-block-group alignfull tj-terms"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'terms_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-body tj-terms__lead"} -->
<p class="tj-body tj-terms__lead"><?php echo esc_html( tejun_check_t( 'terms_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tj-sheet tj-terms__sheet","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sheet tj-terms__sheet"><!-- wp:html -->
<table class="tj-terms__table"><thead><tr><th scope="col"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></th><th scope="col"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></th></tr></thead><tbody><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't1_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't1_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't2_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't2_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't3_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't3_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't4_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't4_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't5_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't5_price' ) ); ?></td></tr><tr><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_item' ) ); ?></span><?php echo esc_html( tejun_check_t( 't6_item' ) ); ?></td><td><span class="tj-cell-label"><?php echo esc_html( tejun_check_t( 'terms_col_price' ) ); ?></span><?php echo esc_html( tejun_check_t( 't6_price' ) ); ?></td></tr></tbody></table>
<!-- /wp:html --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 't_row1' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 't_row2' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
