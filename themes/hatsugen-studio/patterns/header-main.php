<?php
/**
 * Title: Header: floating paper pill
 * Slug: hatsugen-studio/header-main
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Floating paper pill 20px from the top over the hero: studio name left, anchor menu, one ink pill button right; overlay menu below 1100px.
 */
?>
<!-- wp:group {"align":"full","className":"hs-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hs-header"><!-- wp:group {"className":"hs-header__pill","layout":{"type":"default"}} -->
<div class="wp-block-group hs-header__pill"><!-- wp:group {"className":"hs-brand","layout":{"type":"default"}} -->
<div class="wp-block-group hs-brand"><!-- wp:site-title {"level":0,"className":"hs-brand__t"} /--></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"mobile","className":"hs-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--><!-- wp:buttons {"className":"hs-btns hs-header__cta"} -->
<div class="wp-block-buttons hs-btns hs-header__cta"><!-- wp:button {"className":"hs-btn hs-btn--ink"} -->
<div class="wp-block-button hs-btn hs-btn--ink"><a class="wp-block-button__link wp-element-button" href="/booking/"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
