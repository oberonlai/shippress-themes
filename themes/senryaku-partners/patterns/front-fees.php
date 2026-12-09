<?php
/**
 * Title: Front: fees with a coupon stub, inclusions and the price table
 * Slug: senryaku-partners/front-fees
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Inset panel-grey section: the sprint price as one large coupon stub, the list of inclusions, then a full-width six-row price table (item, unit, price).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"fees","className":"sk-sec sk-fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull sk-sec sk-fees"><!-- wp:group {"className":"sk-panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-panel"><!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:group {"className":"sk-head","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head"><!-- wp:heading {"fontSize":"large","className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2 has-large-font-size"><?php echo esc_html( senryaku_partners_t( 'fees_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:html -->
<a class="sk-more" href="/fees/"><?php echo esc_html( senryaku_partners_t( 'fees_link' ) ); ?><span class="sk-disc" aria-hidden="true"><svg width="10" height="10" viewBox="0 0 10 10" focusable="false"><path d="M3.5 1.5 7 5 3.5 8.5" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></span></a>
<!-- /wp:html -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-fees__top","layout":{"type":"default"}} -->
<div class="wp-block-group sk-fees__top"><!-- wp:group {"className":"sk-stub sk-stub--big","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stub sk-stub--big"><!-- wp:group {"className":"sk-stub__top","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stub__top"><!-- wp:paragraph {"className":"sk-chip sk-chip--day"} -->
<p class="sk-chip sk-chip--day"><?php echo esc_html( senryaku_partners_t( 'fee_stub_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-stub__n sk-stub__n--big"} -->
<p class="sk-stub__n sk-stub__n--big"><?php echo esc_html( senryaku_partners_t( 'fee_stub_n' ) ); ?><small><?php echo esc_html( senryaku_partners_t( 'fee_stub_u' ) ); ?></small></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-stub__inc"} -->
<p class="sk-stub__inc"><?php echo esc_html( senryaku_partners_t( 'fee_stub_inc' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="sk-stub__tear" aria-hidden="true"></div>
<!-- /wp:html --><!-- wp:group {"className":"sk-stub__low","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stub__low"><!-- wp:paragraph {"className":"sk-stub__h"} -->
<p class="sk-stub__h"><?php echo esc_html( senryaku_partners_t( 'fee_stub_pay' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-incl","layout":{"type":"default"}} -->
<div class="wp-block-group sk-incl"><!-- wp:heading {"level":3,"className":"sk-incl__h"} -->
<h3 class="wp-block-heading sk-incl__h"><?php echo esc_html( senryaku_partners_t( 'inc_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"sk-checks"} -->
<ul class="wp-block-list sk-checks">
<!-- wp:list-item -->
<li><?php echo esc_html( senryaku_partners_t( 'inc1' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( senryaku_partners_t( 'inc2' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( senryaku_partners_t( 'inc3' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( senryaku_partners_t( 'inc4' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( senryaku_partners_t( 'inc5' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( senryaku_partners_t( 'inc6' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:table {"className":"sk-table"} -->
<figure class="wp-block-table sk-table"><table><thead><tr><th><?php echo esc_html( senryaku_partners_t( 'tbl_item' ) ); ?></th><th><?php echo esc_html( senryaku_partners_t( 'tbl_unit' ) ); ?></th><th><?php echo esc_html( senryaku_partners_t( 'tbl_price' ) ); ?></th></tr></thead><tbody>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee1_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee1_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee1_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee2_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee2_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee2_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee3_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee3_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee3_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee4_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee4_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee4_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee5_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee5_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee5_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee6_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee6_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee6_p' ) ); ?></td></tr>
</tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"sk-fees__note"} -->
<p class="sk-fees__note"><?php echo esc_html( senryaku_partners_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
