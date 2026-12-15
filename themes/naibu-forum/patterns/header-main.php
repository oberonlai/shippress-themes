<?php
/**
 * Title: Header: split nav
 * Slug: naibu-forum/header-main
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Dark 64px sticky bar: menu left, centred wordmark, outline Member login and accent Apply pill right.
 */
?>
<!-- wp:group {"className":"nf-topbar","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull nf-topbar"><!-- wp:group {"className":"nf-in nf-topbar__in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in nf-topbar__in"><!-- wp:navigation {"overlayMenu":"mobile","hasIcon":true,"className":"nf-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:paragraph {"className":"nf-wm"} -->
<p class="nf-wm"><a href="/"><?php echo esc_html( naibu_forum_t( 'wm' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nf-topbar__cta","layout":{"type":"default"}} -->
<div class="wp-block-group nf-topbar__cta"><!-- wp:buttons {"className":"nf-btns"} -->
<div class="wp-block-buttons nf-btns"><!-- wp:button {"className":"nf-btn nf-btn--line nf-btn--sm nf-btn--login"} -->
<div class="wp-block-button nf-btn nf-btn--line nf-btn--sm nf-btn--login"><a class="wp-block-button__link wp-element-button" href="/wp-login.php"><?php echo esc_html( naibu_forum_t( 'nav_login' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"nf-btn nf-btn--sm"} -->
<div class="wp-block-button nf-btn nf-btn--sm"><a class="wp-block-button__link wp-element-button" href="/apply/"><?php echo esc_html( naibu_forum_t( 'nav_apply' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
