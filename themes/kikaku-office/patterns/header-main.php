<?php
/**
 * Title: Header: split nav, wordmark and square book button
 * Slug: kikaku-office/header-main
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Inserter: no
 * Description: White 75px header: wordmark left, four centred links with an ink current bar, a square Book a session button right.
 */
?>
<!-- wp:group {"className":"kk-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-header">
<!-- wp:html -->
<a class="kk-brand" href="<?php echo kikaku_office_url( '/' ); ?>" aria-label="<?php echo kikaku_office_a( 'home_label' ); ?>"><svg class="kk-mark" viewBox="0 0 28 28" width="28" height="28" aria-hidden="true" focusable="false"><rect width="28" height="28" fill="#06C755"/><path d="M7 21V7h3v5.5L15.5 7h3.8l-6 6.2L19.6 21h-3.8l-4.4-5.8L10 16.6V21z" fill="#1E1E1E"/></svg><span class="kk-brand__t"><?php echo esc_html( kikaku_office_t( 'wm' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"white","overlayTextColor":"ink","icon":"menu","className":"kk-nav","ariaLabel":"<?php echo esc_attr( kikaku_office_t( 'menu_label' ) ); ?>","layout":{"type":"flex","orientation":"horizontal"}} --><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikaku_office_t( 'nav_adviser' ) ); ?>","url":"<?php echo kikaku_office_url( '/about/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikaku_office_t( 'nav_ninety' ) ); ?>","url":"<?php echo kikaku_office_url( '/ninety-days/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikaku_office_t( 'nav_cases' ) ); ?>","url":"<?php echo kikaku_office_url( '/cases/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"<?php echo esc_attr( kikaku_office_t( 'nav_fees' ) ); ?>","url":"<?php echo kikaku_office_url( '/fees/' ); ?>","kind":"custom","isTopLevelLink":true} /--><!-- /wp:navigation -->
<!-- wp:buttons {"className":"kk-btns kk-btns--hdr"} -->
<div class="wp-block-buttons kk-btns kk-btns--hdr"><!-- wp:button {"className":"kk-sq kk-sq--b kk-sq--cal"} -->
<div class="wp-block-button kk-sq kk-sq--b kk-sq--cal"><a class="wp-block-button__link wp-element-button" href="<?php echo kikaku_office_url( '/working-session/' ); ?>"><?php echo esc_html( kikaku_office_t( 'cta_session' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
