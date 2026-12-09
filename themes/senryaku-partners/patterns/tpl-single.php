<?php
/**
 * Title: Template: single post
 * Slug: senryaku-partners/tpl-single
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post head with category, date and title, the featured image and the article text.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ihead"><!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:post-terms {"term":"category","className":"sk-chip sk-chip--red"} /-->
<!-- wp:post-title {"level":1,"fontSize":"xx-large","className":"sk-h1"} /-->
<!-- wp:post-date {"format":"j M Y","className":"sk-pcard__d"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-article","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-article"><!-- wp:group {"className":"sk-in sk-article__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-article__in"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"sk-article__img"} /-->
<!-- wp:post-content {"layout":{"type":"constrained"}} /-->
<!-- wp:post-terms {"term":"post_tag","prefix":"# ","className":"sk-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
