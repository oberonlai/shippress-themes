<?php
/**
 * Title: Page: fees
 * Slug: senryaku-partners/page-fees
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Fees: seam head, the sprint price as one large coupon stub, the full-width six-row price table, what is not included and the booking query bar.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ih","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ih">
<!-- wp:group {"className":"sk-ih__stage","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__stage">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-ih__photo"} -->
<figure class="wp-block-image size-full sk-ih__photo"><img src="<?php echo senryaku_partners_img( 'img-10.webp' ); ?>" alt="<?php echo senryaku_partners_a( 'alt_img10' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:html -->
<div class="sk-ih__field" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-ih__ink","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__ink">
<!-- wp:heading {"level":1,"className":"sk-h1"} -->
<h1 class="wp-block-heading sk-h1"><?php echo esc_html( senryaku_partners_t( 'fe_title' ) ); ?></h1>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-ih__light","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__light">
<!-- wp:html -->
<p class="sk-h1" aria-hidden="true"><?php echo esc_html( senryaku_partners_t( 'fe_title' ) ); ?></p>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-in sk-ih__lede","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-ih__lede">
<!-- wp:paragraph {"className":"sk-lede"} -->
<p class="sk-lede"><?php echo esc_html( senryaku_partners_t( 'fe_intro' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-fees sk-fees--in","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-fees sk-fees--in">
<!-- wp:group {"className":"sk-panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-panel">
<!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in">
<!-- wp:group {"className":"sk-fees__top","layout":{"type":"default"}} -->
<div class="wp-block-group sk-fees__top">
<!-- wp:group {"className":"sk-stub sk-stub--big","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stub sk-stub--big">
<!-- wp:group {"className":"sk-stub__top","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stub__top">
<!-- wp:paragraph {"className":"sk-chip sk-chip--day"} -->
<p class="sk-chip sk-chip--day"><?php echo esc_html( senryaku_partners_t( 'fee_stub_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-stub__n sk-stub__n--big"} -->
<p class="sk-stub__n sk-stub__n--big"><?php echo esc_html( senryaku_partners_t( 'fee_stub_n' ) ); ?><small><?php echo esc_html( senryaku_partners_t( 'fee_stub_u' ) ); ?></small></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-stub__inc"} -->
<p class="sk-stub__inc"><?php echo esc_html( senryaku_partners_t( 'fee_stub_inc' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="sk-stub__tear" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-stub__low","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stub__low">
<!-- wp:paragraph {"className":"sk-stub__h"} -->
<p class="sk-stub__h"><?php echo esc_html( senryaku_partners_t( 'fee_stub_pay' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-fees__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-fees__text">
<!-- wp:heading {"level":2,"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( senryaku_partners_t( 'fe_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'fe_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'fe_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:table {"className":"sk-table"} -->
<figure class="wp-block-table sk-table"><table><thead><tr><th><?php echo esc_html( senryaku_partners_t( 'tbl_item' ) ); ?></th><th><?php echo esc_html( senryaku_partners_t( 'tbl_unit' ) ); ?></th><th><?php echo esc_html( senryaku_partners_t( 'tbl_price' ) ); ?></th></tr></thead><tbody>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee1_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee1_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee1_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee2_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee2_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee2_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee3_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee3_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee3_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee4_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee4_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee4_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee5_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee5_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee5_p' ) ); ?></td></tr>
<tr><td><?php echo esc_html( senryaku_partners_t( 'fee6_i' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee6_u' ) ); ?></td><td><?php echo esc_html( senryaku_partners_t( 'fee6_p' ) ); ?></td></tr>
</tbody></table></figure>
<!-- /wp:table -->
<!-- wp:paragraph {"className":"sk-fees__note"} -->
<p class="sk-fees__note"><?php echo esc_html( senryaku_partners_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-irow","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-irow">
<!-- wp:group {"className":"sk-in sk-irow__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-irow__in">
<!-- wp:heading {"level":2,"className":"sk-h2 sk-irow__h"} -->
<h2 class="wp-block-heading sk-h2 sk-irow__h"><?php echo esc_html( senryaku_partners_t( 'fe_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-irow__b","layout":{"type":"default"}} -->
<div class="wp-block-group sk-irow__b">
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'fe_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'fe_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-irow","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-irow">
<!-- wp:group {"className":"sk-in sk-irow__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-irow__in">
<!-- wp:heading {"level":2,"className":"sk-h2 sk-irow__h"} -->
<h2 class="wp-block-heading sk-h2 sk-irow__h"><?php echo esc_html( senryaku_partners_t( 'fe_s3_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-irow__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-irow__b sp-reveal sp-reveal--up">
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'fe_s3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'fe_s3_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-irow__fig"} -->
<figure class="wp-block-image size-full sk-irow__fig"><img src="<?php echo senryaku_partners_img( 'img-02.webp' ); ?>" alt="<?php echo senryaku_partners_a( 'alt_img02' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-iclose","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-iclose">
<!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in">
<!-- wp:group {"className":"sk-qbar","layout":{"type":"default"}} -->
<div class="wp-block-group sk-qbar">
<!-- wp:html -->
<svg class="sk-qbar__g" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="1" y="1" width="18" height="18"/><path d="M13 1 7 19"/></svg>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"sk-qbar__t"} -->
<p class="sk-qbar__t"><?php echo esc_html( senryaku_partners_t( 'close_bar' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"sk-qbar__btn"} -->
<div class="wp-block-buttons sk-qbar__btn"><!-- wp:button {"className":"sk-btn-bar"} -->
<div class="wp-block-button sk-btn-bar"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( senryaku_partners_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
