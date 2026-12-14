<?php
/**
 * Title: Header: site title, centred menu, commission pill
 * Slug: mihon-studio/header-main
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: In-flow 72px charcoal bar: site title and tagline at the left, one navigation block centred with a magenta dot on the current page, one magenta pill at the right; overlay menu below 1100px.
 */
?>
<!-- wp:group {"align":"full","className":"mh-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mh-header"><!-- wp:group {"className":"mh-header__in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-header__in"><!-- wp:group {"className":"mh-brand","layout":{"type":"default"}} -->
<div class="wp-block-group mh-brand"><!-- wp:site-title {"level":0,"className":"mh-brand__t"} /--><!-- wp:paragraph {"className":"mh-brand__tag"} -->
<p class="mh-brand__tag"><?php echo esc_html( mihon_studio_t( 'brand_tag' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:navigation {"overlayMenu":"always","className":"mh-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--><!-- wp:buttons {"className":"mh-btns mh-header__cta"} -->
<div class="wp-block-buttons mh-btns mh-header__cta"><!-- wp:button {"className":"mh-btn mh-btn--pill"} -->
<div class="wp-block-button mh-btn mh-btn--pill"><a class="wp-block-button__link wp-element-button" href="/commission/"><?php echo esc_html( mihon_studio_t( 'cta_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
