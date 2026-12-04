<?php
/**
 * Title: Header: top bar
 * Slug: shokan-studio/header-main
 * Categories: shokan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: White 80 px bar: wordmark, centred anchor menu and an outline pill.
 */
?>
<!-- wp:group {"align":"full","className":"sk-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-header">
<!-- wp:group {"className":"sk-bar","layout":{"type":"default"}} -->
<div class="wp-block-group sk-bar">
<!-- wp:paragraph {"className":"sk-wordmark"} -->
<p class="sk-wordmark"><a href="/"><?php echo esc_html( shokan_studio_t( 'wordmark' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:navigation {"overlayMenu":"mobile","className":"sk-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /-->
<!-- wp:buttons {"className":"sk-pill sk-pill--out"} -->
<div class="wp-block-buttons sk-pill sk-pill--out"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/#request"><?php echo esc_html( shokan_studio_t( 'btn_head' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
