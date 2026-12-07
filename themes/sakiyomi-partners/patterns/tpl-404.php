<?php
/**
 * Title: Template: not found
 * Slug: sakiyomi-partners/tpl-404
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Inserter: no
 * Description: Split head with a short message and a button home.
 */
?>
<!-- wp:group {"className":"sk-head","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-head"><!-- wp:group {"className":"sk-head__media","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__media"><!-- wp:group {"className":"sk-frame sk-frame--window","layout":{"type":"default"}} -->
<div class="wp-block-group sk-frame sk-frame--window"><!-- wp:group {"className":"sk-head__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo sakiyomi_partners_img( 'wall-corner.webp' ); ?>" alt="<?php echo sakiyomi_partners_a( 'alt_head' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-head__copy","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__copy"><!-- wp:html -->
<div class="sk-bar" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:heading {"level":1,"className":"sk-h1 sk-h1--in"} -->
<h1 class="wp-block-heading sk-h1 sk-h1--in"><?php echo esc_html( sakiyomi_partners_t( 'tpl_404_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-lede sk-lede--in"} -->
<p class="sk-lede sk-lede--in"><?php echo esc_html( sakiyomi_partners_t( 'tpl_404_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-in sk-in--c","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-in--c"><!-- wp:buttons {"className":"sk-btns"} -->
<div class="wp-block-buttons sk-btns"><!-- wp:button {"className":"sk-cta"} -->
<div class="wp-block-button sk-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo sakiyomi_partners_url( '/' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'tpl_404_b' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
