<?php
/**
 * Title: Template: single post
 * Slug: hyoban-partners/tpl-single
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post head on a grey strip, featured image and text.
 */
?>
<!-- wp:group {"className":"hp-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-phead"><!-- wp:group {"className":"hp-in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in"><!-- wp:group {"className":"hp-strip","layout":{"type":"default"}} -->
<div class="wp-block-group hp-strip"><!-- wp:post-terms {"term":"category","className":"hp-eyebrow"} /-->
<!-- wp:post-title {"level":1,"className":"hp-h2"} /--></div>
<!-- /wp:group --><!-- wp:post-date {"format":"j F Y","className":"hp-lead"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"hp-article","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-article"><!-- wp:group {"className":"hp-in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in"><!-- wp:post-featured-image {"aspectRatio":"16/9"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:paragraph {"className":"hp-textlink hp-textlink--ink"} -->
<p class="hp-textlink hp-textlink--ink"><a href="/notes/"><?php echo esc_html( hyoban_partners_t( 'post_back' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
