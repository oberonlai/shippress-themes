<?php
/**
 * Title: Journal entry
 * Slug: enshu-academy/tpl-single
 * Categories: enshu-academy
 * Keywords: college, apprenticeship, electrical
 * Viewport Width: 1440
 * Inserter: no
 * Description: Category label, serif title, date, the featured photograph in the framed window, the text and neighbouring entries.
 */
?>
<!-- wp:group {"tagName":"article","align":"full","className":"ea-sec ea-article","layout":{"type":"default"}} -->
<article class="wp-block-group alignfull ea-sec ea-article"><!-- wp:group {"className":"ea-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group ea-pagehead"><!-- wp:post-terms {"term":"category","className":"ea-label"} /-->

<!-- wp:post-title {"level":1,"className":"ea-h1 ea-h1--page"} /-->

<!-- wp:post-date {"format":"j F Y","className":"ea-post__meta"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"2.42/1","className":"ea-feature"} /-->

<!-- wp:post-content {"className":"ea-prose","layout":{"type":"constrained"}} /-->

<!-- wp:group {"className":"ea-article__foot","layout":{"type":"default"}} -->
<div class="wp-block-group ea-article__foot"><!-- wp:post-terms {"term":"post_tag","className":"ea-tags"} /-->

<!-- wp:group {"className":"ea-post-nav","layout":{"type":"default"}} -->
<div class="wp-block-group ea-post-nav"><!-- wp:post-navigation-link {"type":"previous","label":<?php echo wp_json_encode( enshu_academy_t( 'earlier' ) ); ?>,"showTitle":true,"linkLabel":true} /-->

<!-- wp:post-navigation-link {"textAlign":"right","label":<?php echo wp_json_encode( enshu_academy_t( 'later' ) ); ?>,"showTitle":true,"linkLabel":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->