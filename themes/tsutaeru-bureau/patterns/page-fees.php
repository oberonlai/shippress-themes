<?php
/**
 * Title: Page: Fees
 * Slug: tsutaeru-bureau/page-fees
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Ink opener, the eight-line price table with an Add-ons row, notes, three what-is-included cards and the brief band.
 */
?>
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":1,"className":"tb-opener__t"} -->
<h1 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'fx_open_t' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'fx_open_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-feesec__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-feesec__in tb-in">
<!-- wp:paragraph {"className":"tb-lede"} -->
<p class="tb-lede"><?php echo esc_html( tsutaeru_bureau_t( 'fx_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tb-feesec__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-feesec__panel">
<!-- wp:paragraph {"className":"tb-feesec__lead"} -->
<p class="tb-feesec__lead"><?php echo esc_html( tsutaeru_bureau_t( 'fx_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<table class="tb-fees"><thead><tr><th scope="col"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></th><th scope="col"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></th><th scope="col" class="tb-fees__p"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></th></tr></thead><tbody><tr id="fee-1"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe1_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe1_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe1_p' ) ); ?></td></tr><tr id="fee-2"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe2_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe2_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe2_p' ) ); ?></td></tr><tr id="fee-3"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe3_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe3_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe3_p' ) ); ?></td></tr><tr id="fee-4"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe4_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe4_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe4_p' ) ); ?></td></tr><tr id="fee-5"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe5_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe5_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe5_p' ) ); ?></td></tr><tr id="fee-6" class="tb-fees__hl"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe6_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe6_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe6_p' ) ); ?></td></tr><tr class="tb-fees__sub"><th scope="colgroup" colspan="3"><?php echo esc_html( tsutaeru_bureau_t( 'fe_addons' ) ); ?></th></tr><tr id="fee-7"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe7_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe7_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe7_p' ) ); ?></td></tr><tr id="fee-8"><th scope="row" class="tb-fees__i"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_item' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe8_i' ) ); ?></th><td class="tb-fees__d"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_inc' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe8_d' ) ); ?></td><td class="tb-fees__p"><span class="tb-cell-label"><?php echo esc_html( tsutaeru_bureau_t( 'fe_col_price' ) ); ?></span><?php echo esc_html( tsutaeru_bureau_t( 'fe8_p' ) ); ?></td></tr></tbody></table>
<!-- /wp:html --><!-- wp:paragraph {"className":"tb-feesec__note"} -->
<p class="tb-feesec__note"><?php echo esc_html( tsutaeru_bureau_t( 'fe_note2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'fe_bar' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-two","layout":{"type":"default"}} -->
<div class="wp-block-group tb-two">
<!-- wp:group {"className":"tb-panel tb-story","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-story">
<!-- wp:heading {"level":3,"className":"tb-story__h"} -->
<h3 class="wp-block-heading tb-story__h"><?php echo esc_html( tsutaeru_bureau_t( 'fx_h_add' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'fx_add_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'fx_add_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-panel tb-story","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-story">
<!-- wp:heading {"level":3,"className":"tb-story__h"} -->
<h3 class="wp-block-heading tb-story__h"><?php echo esc_html( tsutaeru_bureau_t( 'fx_h_vat' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'fx_vat_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'fx_vat_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-service","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-service">
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":2,"className":"tb-opener__t"} -->
<h2 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'fx_inc_t' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'fx_inc_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-service__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-service__in tb-in">
<!-- wp:group {"className":"tb-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cards sp-stagger">
<!-- wp:group {"className":"tb-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card sp-reveal sp-reveal--up">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tb-card__img"} -->
<figure class="wp-block-image size-full tb-card__img"><img src="<?php echo tsutaeru_bureau_img( 'h07-workshop.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h07' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card__body">
<!-- wp:heading {"level":3,"className":"tb-card__h"} -->
<h3 class="wp-block-heading tb-card__h"><?php echo esc_html( tsutaeru_bureau_t( 'fi3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-card__p"} -->
<p class="tb-card__p"><?php echo esc_html( tsutaeru_bureau_t( 'fi3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/ninety-days/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'fx_bar1' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card sp-reveal sp-reveal--up">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tb-card__img"} -->
<figure class="wp-block-image size-full tb-card__img"><img src="<?php echo tsutaeru_bureau_img( 'h14-desk.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h14' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card__body">
<!-- wp:heading {"level":3,"className":"tb-card__h"} -->
<h3 class="wp-block-heading tb-card__h"><?php echo esc_html( tsutaeru_bureau_t( 'fi4_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-card__p"} -->
<p class="tb-card__p"><?php echo esc_html( tsutaeru_bureau_t( 'fi4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/work/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'fx_bar2' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card sp-reveal sp-reveal--up">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tb-card__img"} -->
<figure class="wp-block-image size-full tb-card__img"><img src="<?php echo tsutaeru_bureau_img( 'h03-valve.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h03' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card__body">
<!-- wp:heading {"level":3,"className":"tb-card__h"} -->
<h3 class="wp-block-heading tb-card__h"><?php echo esc_html( tsutaeru_bureau_t( 'fi5_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-card__p"} -->
<p class="tb-card__p"><?php echo esc_html( tsutaeru_bureau_t( 'fi5_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'fx_bar3' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-cta","tagName":"section","align":"full","anchor":"brief","layout":{"type":"default"}} -->
<section id="brief" class="wp-block-group alignfull tb-cta">
<!-- wp:group {"className":"tb-cta__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__in tb-in">
<!-- wp:group {"className":"tb-cta__l","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__l">
<!-- wp:heading {"level":2,"className":"tb-h1 tb-h1--cta"} -->
<h2 class="wp-block-heading tb-h1 tb-h1--cta"><?php echo esc_html( tsutaeru_bureau_t( 'cb_l1' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'cb_l2' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'cb_l3' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule"/>
<!-- /wp:separator --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-cta__r","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__r">
<!-- wp:paragraph {"className":"tb-cta__p"} -->
<p class="tb-cta__p"><?php echo esc_html( tsutaeru_bureau_t( 'cb_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--lg"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--lg"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"tb-cta__small"} -->
<p class="tb-cta__small"><?php echo esc_html( tsutaeru_bureau_t( 'cb_small' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
