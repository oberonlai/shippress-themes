<?php
/**
 * Title: Template: single note
 * Slug: sakiyomi-partners/tpl-single
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Inserter: no
 * Description: Split head with the featured image in a rim frame, the note text and a request button.
 */
?>
<!-- wp:group {"className":"sk-head sk-head--post","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-head sk-head--post"><!-- wp:group {"className":"sk-head__media","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__media"><!-- wp:group {"className":"sk-frame sk-frame--window","layout":{"type":"default"}} -->
<div class="wp-block-group sk-frame sk-frame--window"><!-- wp:post-featured-image {"className":"sk-head__img"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-head__copy","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__copy"><!-- wp:html -->
<div class="sk-bar" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:post-terms {"term":"category","className":"sk-eyebrow"} /-->
<!-- wp:post-title {"level":1,"className":"sk-h1 sk-h1--in"} /-->
<!-- wp:post-date {"className":"sk-lede sk-lede--in"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-in sk-in--post","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-in--post"><!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"sk-tags"} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-in sk-in--c","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-in--c"><!-- wp:buttons {"className":"sk-btns"} -->
<div class="wp-block-buttons sk-btns"><!-- wp:button {"className":"sk-cta"} -->
<div class="wp-block-button sk-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo sakiyomi_partners_url( '/#request' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'cta_request' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
