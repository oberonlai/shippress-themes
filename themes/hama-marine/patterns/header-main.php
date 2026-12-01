<?php
/**
 * Title: Header: centred wordmark and single menu
 * Slug: hama-marine/header-main
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Inserter: no
 * Description: Header: centred wordmark and single menu
 */
?>
<!-- wp:group {"className":"hm-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hm-header"><!-- wp:group {"className":"hm-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group hm-header__in"><!-- wp:html -->
<p class="hm-langs" aria-label="<?php echo hama_marine_a( 'hdr_langs' ); ?>"><span class="hm-langs__c" aria-current="true">EN</span><span>ZH</span><span>JA</span><span>FR</span><span>DE</span></p>
<!-- /wp:html -->
<!-- wp:html -->
<a class="hm-brand" href="<?php echo hama_marine_url( '/' ); ?>" aria-label="<?php echo hama_marine_a( 'home_label' ); ?>"><svg class="hm-brand__mark" viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="#0D0D0D" stroke-width="1.5" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M10 3a7 7 0 1 1-7 7"/><path d="M10 6.5a3.5 3.5 0 1 1-3.5 3.5"/><path d="M10 .8a9.2 9.2 0 0 1 9.2 9.2"/></svg><span class="hm-brand__txt"><span class="hm-brand__name"><?php echo esc_html( hama_marine_t( 'wm_name' ) ); ?></span><span class="hm-brand__sub"><?php echo esc_html( hama_marine_t( 'wm_sub' ) ); ?></span></span></a>
<!-- /wp:html -->
<!-- wp:html -->
<p class="hm-tools"><a class="hm-tools__shop" href="<?php echo hama_marine_url( '/shop/' ); ?>"><?php echo esc_html( hama_marine_t( 'hdr_shop' ) ); ?></a><?php if ( function_exists( 'wc_get_cart_url' ) ) : ?><a class="hm-tools__cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php echo hama_marine_a( 'hdr_cart' ); ?>"><svg class="hm-ico" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 4h3l2.4 11h10.2L21 7H7M10 20a1 1 0 1 0 0-.01M17 20a1 1 0 1 0 0-.01"/></svg></a><?php endif; ?></p>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"base","overlayTextColor":"ink","className":"hm-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
