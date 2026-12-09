<?php
/**
 * Title: Front: dashed fee ledger
 * Slug: tsuzuri-partners/front-fees
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: The seven-row price ledger with dashed rules, price column right-aligned.
 */
?>
<!-- wp:group {"anchor":"fees","tagName":"section","align":"full","className":"tp-sec tp-fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull tp-sec tp-fees"><!-- wp:group {"className":"tp-in","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in"><!-- wp:group {"className":"tp-fees__head","layout":{"type":"default"}} -->
<div class="wp-block-group tp-fees__head"><!-- wp:group {"className":"tp-fees__word","layout":{"type":"default"}} -->
<div class="wp-block-group tp-fees__word"><!-- wp:heading {"level":2,"fontSize":"xx-large","className":"tp-word"} -->
<h2 class="wp-block-heading tp-word has-xx-large-font-size"><?php echo esc_html( tp_t( 'fees_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<span class="tp-ticks" aria-hidden="true"></span>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tp-body"} -->
<p class="tp-body"><?php echo esc_html( tp_t( 'fees_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:table {"hasFixedLayout":true,"className":"tp-ledger"} -->
<figure class="wp-block-table tp-ledger"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( tp_t( 'fees_c1' ) ); ?></th><th><?php echo esc_html( tp_t( 'fees_c2' ) ); ?></th><th><?php echo esc_html( tp_t( 'fees_c3' ) ); ?></th><th><?php echo esc_html( tp_t( 'fees_c4' ) ); ?></th></tr></thead><tbody><tr><td><strong><?php echo esc_html( tp_t( 'fee1_n' ) ); ?></strong></td><td><?php echo esc_html( tp_t( 'fee1_w' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee1_t' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee1_p' ) ); ?></td></tr><tr><td><strong><?php echo esc_html( tp_t( 'fee2_n' ) ); ?></strong></td><td><?php echo esc_html( tp_t( 'fee2_w' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee2_t' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee2_p' ) ); ?></td></tr><tr><td><strong><?php echo esc_html( tp_t( 'fee3_n' ) ); ?></strong></td><td><?php echo esc_html( tp_t( 'fee3_w' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee3_t' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee3_p' ) ); ?></td></tr><tr><td><strong><?php echo esc_html( tp_t( 'fee4_n' ) ); ?></strong></td><td><?php echo esc_html( tp_t( 'fee4_w' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee4_t' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee4_p' ) ); ?></td></tr><tr><td><strong><?php echo esc_html( tp_t( 'fee5_n' ) ); ?></strong></td><td><?php echo esc_html( tp_t( 'fee5_w' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee5_t' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee5_p' ) ); ?></td></tr><tr><td><strong><?php echo esc_html( tp_t( 'fee6_n' ) ); ?></strong></td><td><?php echo esc_html( tp_t( 'fee6_w' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee6_t' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee6_p' ) ); ?></td></tr><tr><td><strong><?php echo esc_html( tp_t( 'fee7_n' ) ); ?></strong></td><td><?php echo esc_html( tp_t( 'fee7_w' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee7_t' ) ); ?></td><td><?php echo esc_html( tp_t( 'fee7_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:group {"className":"tp-fees__foot","layout":{"type":"default"}} -->
<div class="wp-block-group tp-fees__foot"><!-- wp:paragraph {"className":"tp-fees__note"} -->
<p class="tp-fees__note"><?php echo esc_html( tp_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-link"} -->
<p class="tp-link"><a href="/fees/"><?php echo esc_html( tp_t( 'fees_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
