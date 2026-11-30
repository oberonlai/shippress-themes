<?php
/**
 * Title: Header: top bar
 * Slug: moku-floors/header-main
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: One top bar: wordmark, the one menu and the Book a visit pill.
 */
?>
<!-- wp:group {"align":"full","className":"mk-top","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mk-top"><!-- wp:group {"className":"mk-top__in","layout":{"type":"default"}} -->
<div class="wp-block-group mk-top__in"><!-- wp:html -->
<a class="mk-brand " href="<?php echo moku_floors_url( '/' ); ?>" aria-label="<?php echo moku_floors_a( 'wm_label' ); ?>"><svg class="mk-mark" viewBox="0 0 22 17" width="22" height="17" aria-hidden="true" focusable="false"><rect x="0" y="0" width="22" height="4" fill="currentColor"/><rect x="6" y="6.5" width="16" height="4" fill="currentColor"/><rect x="0" y="13" width="22" height="4" fill="currentColor"/></svg><span class="mk-brand__txt"><span class="mk-brand__name">MOKU</span><span class="mk-brand__sub">FLOORS</span></span></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"mk-nav","layout":{"type":"flex","orientation":"horizontal"}} /-->
<!-- wp:buttons {"className":"mk-top__btn"} -->
<div class="wp-block-buttons mk-top__btn"><!-- wp:button {"className":"mk-pill"} -->
<div class="wp-block-button mk-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo moku_floors_url( '/visit/#book' ); ?>"><?php echo esc_html( moku_floors_t( 'cta_top' ) ); ?><svg class="mk-arr" viewBox="0 0 16 10" width="16" height="10" aria-hidden="true" focusable="false"><path d="M0 5h14M10 1l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
