<?php
/**
 * Title: Template: single post
 * Slug: senryaku-partners/tpl-single
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post: small seam head, category and date, the featured image and the article text.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ih sk-ih--nophoto sk-ih--sm","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ih sk-ih--nophoto sk-ih--sm">
<!-- wp:group {"className":"sk-ih__stage","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__stage">
<!-- wp:html -->
<div class="sk-ih__field" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-ih__ink","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__ink">
<!-- wp:post-title {"level":1,"isLink":false,"className":"sk-h1"} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-ih__light sk-ih__dup","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__light sk-ih__dup">
<!-- wp:post-title {"level":0,"isLink":false,"className":"sk-h1 sk-ih__dup"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-artmeta","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-artmeta">
<!-- wp:group {"className":"sk-in sk-article__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-article__in">
<!-- wp:post-terms {"term":"category","className":"sk-chip sk-chip--red"} /-->
<!-- wp:post-date {"format":"j M Y","className":"sk-pcard__d"} /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-article","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-article"><!-- wp:group {"className":"sk-in sk-article__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-article__in"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"sk-article__img"} /-->
<!-- wp:post-content {"layout":{"type":"constrained"}} /-->
<!-- wp:post-terms {"term":"post_tag","prefix":"# ","className":"sk-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-iclose","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-iclose">
<!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in">
<!-- wp:group {"className":"sk-qbar","layout":{"type":"default"}} -->
<div class="wp-block-group sk-qbar">
<!-- wp:html -->
<svg class="sk-qbar__g" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="1" y="1" width="18" height="18"/><path d="M13 1 7 19"/></svg>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"sk-qbar__t"} -->
<p class="sk-qbar__t"><?php echo esc_html( senryaku_partners_t( 'close_bar' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"sk-qbar__btn"} -->
<div class="wp-block-buttons sk-qbar__btn"><!-- wp:button {"className":"sk-btn-bar"} -->
<div class="wp-block-button sk-btn-bar"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( senryaku_partners_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
