<?php
/**
 * Title: Header: split nav, wordmark and twin pills
 * Slug: sakiyomi-partners/header-main
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Inserter: no
 * Description: Sticky white 80px header: six anchor links left, wordmark with a stepped-squares mark centre, a pale and a solid pill right.
 */
?>
<!-- wp:group {"className":"sk-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-header"><!-- wp:html -->
<a class="sk-brand" href="<?php echo sakiyomi_partners_url( '/' ); ?>" aria-label="<?php echo sakiyomi_partners_a( 'home_label' ); ?>"><svg class="sk-mark" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><rect x="0" y="0" width="6" height="6" fill="#D63A2F"/><rect x="8" y="8" width="6" height="6" fill="#D63A2F"/><rect x="16" y="16" width="6" height="6" fill="#D63A2F"/></svg><span class="sk-brand__t"><?php echo esc_html( sakiyomi_partners_t( 'wm' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"white","overlayTextColor":"ink","icon":"menu","className":"sk-nav","ariaLabel":"<?php echo esc_attr( sakiyomi_partners_t( 'menu_label' ) ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'nav_why' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/#why' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'nav_offers' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/#offers' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'nav_method' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/#method' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'nav_cases' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/#cases' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'nav_fees' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/#fees' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( sakiyomi_partners_t( 'nav_faq' ) ); ?>","url":"<?php echo sakiyomi_partners_url( '/#faq' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- /wp:navigation -->
<!-- wp:buttons {"className":"sk-pills"} -->
<div class="wp-block-buttons sk-pills"><!-- wp:button {"className":"sk-pill sk-pill--pale"} -->
<div class="wp-block-button sk-pill sk-pill--pale"><a class="wp-block-button__link wp-element-button" href="<?php echo sakiyomi_partners_url( '/#method' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'cta_sample' ) ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"sk-pill sk-pill--solid"} -->
<div class="wp-block-button sk-pill sk-pill--solid"><a class="wp-block-button__link wp-element-button" href="<?php echo sakiyomi_partners_url( '/#request' ); ?>"><span class="sk-pill__long"><?php echo esc_html( sakiyomi_partners_t( 'cta_request' ) ); ?></span><span class="sk-pill__short"><?php echo esc_html( sakiyomi_partners_t( 'cta_request_short' ) ); ?></span></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
