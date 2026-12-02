<?php
/**
 * Title: Front: services and fees
 * Slug: iroha-identity/front-services
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Home fee table on cool paper with six services
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-services","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-services"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:group {"className":"ii-services__head ii-split","layout":{"type":"default"}} -->
<div class="wp-block-group ii-services__head ii-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'svc_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"ii-h2"} -->
<h2 class="wp-block-heading ii-h2"><?php echo esc_html( iroha_identity_t( 'svc_h2' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'svc_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:table {"className":"ii-prices"} -->
<figure class="wp-block-table ii-prices"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( iroha_identity_t( 'fee_h_svc' ) ); ?></th><th><?php echo esc_html( iroha_identity_t( 'fee_h_inc' ) ); ?></th><th><?php echo esc_html( iroha_identity_t( 'fee_h_dur' ) ); ?></th><th><?php echo esc_html( iroha_identity_t( 'fee_h_price' ) ); ?></th></tr></thead><tbody><tr><td class="ii-prices__svc"><?php echo esc_html( iroha_identity_t( 'fee_1' ) ); ?></td><td class="ii-prices__inc"><?php echo esc_html( iroha_identity_t( 'fee_1_inc' ) ); ?></td><td class="ii-prices__dur"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_dur_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_1_dur' ) ); ?></td><td class="ii-prices__price"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_price_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_1_price' ) ); ?></td></tr><tr><td class="ii-prices__svc"><?php echo esc_html( iroha_identity_t( 'fee_2' ) ); ?></td><td class="ii-prices__inc"><?php echo esc_html( iroha_identity_t( 'fee_2_inc' ) ); ?></td><td class="ii-prices__dur"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_dur_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_2_dur' ) ); ?></td><td class="ii-prices__price"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_price_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_2_price' ) ); ?></td></tr><tr><td class="ii-prices__svc"><?php echo esc_html( iroha_identity_t( 'fee_3' ) ); ?></td><td class="ii-prices__inc"><?php echo esc_html( iroha_identity_t( 'fee_3_inc' ) ); ?></td><td class="ii-prices__dur"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_dur_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_3_dur' ) ); ?></td><td class="ii-prices__price"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_price_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_3_price' ) ); ?></td></tr><tr><td class="ii-prices__svc"><?php echo esc_html( iroha_identity_t( 'fee_4' ) ); ?></td><td class="ii-prices__inc"><?php echo esc_html( iroha_identity_t( 'fee_4_inc' ) ); ?></td><td class="ii-prices__dur"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_dur_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_4_dur' ) ); ?></td><td class="ii-prices__price"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_price_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_4_price' ) ); ?></td></tr><tr><td class="ii-prices__svc"><?php echo esc_html( iroha_identity_t( 'fee_5' ) ); ?></td><td class="ii-prices__inc"><?php echo esc_html( iroha_identity_t( 'fee_5_inc' ) ); ?></td><td class="ii-prices__dur"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_dur_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_5_dur' ) ); ?></td><td class="ii-prices__price"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_price_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_5_price' ) ); ?></td></tr><tr><td class="ii-prices__svc"><?php echo esc_html( iroha_identity_t( 'fee_6' ) ); ?></td><td class="ii-prices__inc"><?php echo esc_html( iroha_identity_t( 'fee_6_inc' ) ); ?></td><td class="ii-prices__dur"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_dur_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_6_dur' ) ); ?></td><td class="ii-prices__price"><span class="iroha-cell-label"><?php echo esc_html( iroha_identity_t( 'fee_price_label' ) ); ?></span><?php echo esc_html( iroha_identity_t( 'fee_6_price' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph {"className":"ii-note"} -->
<p class="ii-note"><?php echo esc_html( iroha_identity_t( 'svc_note' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/services/' ); ?>"><?php echo esc_html( iroha_identity_t( 'svc_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
