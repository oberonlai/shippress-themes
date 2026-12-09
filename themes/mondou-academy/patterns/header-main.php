<?php
/**
 * Title: Header: wordmark, anchor menu, reserve pill
 * Slug: mondou-academy/header-main
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Sticky 60px ink bar: wordmark left, anchor menu, one violet reserve pill right; overlay menu below 782px.
 */
?>
<!-- wp:group {"align":"full","className":"mo-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mo-header"><!-- wp:group {"className":"mo-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-header__in"><!-- wp:site-title {"level":0,"className":"mo-brand"} /--><!-- wp:navigation {"overlayMenu":"mobile","className":"mo-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"right"}} /--><!-- wp:buttons {"className":"mo-btns mo-header__cta"} -->
<div class="wp-block-buttons mo-btns mo-header__cta"><!-- wp:button {"className":"mo-pill"} -->
<div class="wp-block-button mo-pill"><a class="wp-block-button__link wp-element-button" href="/#reserve"><?php echo esc_html( mondou_academy_t( 'cta_reserve' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
