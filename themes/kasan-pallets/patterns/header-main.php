<?php
/**
 * Title: Header: two-row sticky bar with centred menu
 * Slug: kasan-pallets/header-main
 * Categories: kasan-pallets
 * Keywords: pallet pool, depot, landing
 * Viewport Width: 1440
 * Inserter: no
 * Description: Translucent white sticky header: wordmark left, phone and one filled pill right, the one centred anchor menu in a second row.
 */
?>
<!-- wp:group {"className":"kp-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kp-header"><!-- wp:group {"className":"kp-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-header__in"><!-- wp:html -->
<a class="kp-brand" href="<?php echo kasan_pallets_url( '/' ); ?>" aria-label="<?php echo kasan_pallets_a( 'home_label' ); ?>"><span class="kp-brand__mark" aria-hidden="true"><svg viewBox="0 0 18 15" width="18" height="15" focusable="false"><rect x="0" y="0" width="18" height="3" fill="#5C6652"/><rect x="0" y="6" width="4" height="3" fill="#5C6652"/><rect x="7" y="6" width="4" height="3" fill="#5C6652"/><rect x="14" y="6" width="4" height="3" fill="#5C6652"/><rect x="0" y="12" width="18" height="3" fill="#5C6652"/></svg></span><span class="kp-brand__txt"><span class="kp-brand__name"><?php echo esc_html( kasan_pallets_t( 'wm_name' ) ); ?></span><span class="kp-brand__sub"><?php echo esc_html( kasan_pallets_t( 'wm_sub' ) ); ?></span></span></a>
<!-- /wp:html -->
<!-- wp:group {"className":"kp-header__tools","layout":{"type":"default"}} -->
<div class="wp-block-group kp-header__tools"><!-- wp:paragraph {"className":"kp-phone"} -->
<p class="kp-phone"><a href="tel:+4903044102208"><?php echo esc_html( kasan_pallets_t( 'phone' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-hpill"} -->
<p class="kp-hpill"><a href="<?php echo kasan_pallets_url( '/open-an-account/' ); ?>"><span class="kp-pill__t"><?php echo esc_html( kasan_pallets_t( 'cta_open' ) ); ?></span><span class="kp-pill__c" aria-hidden="true"></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"base","overlayTextColor":"ink","className":"kp-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
