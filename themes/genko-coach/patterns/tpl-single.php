<?php
/**
 * Title: Note or story
 * Slug: genko-coach/tpl-single
 * Categories: genko-coach
 * Keywords: article, note, story
 * Viewport Width: 1440
 * Inserter: no
 * Description: Category label with an ochre bar, serif title, date, the featured photograph, the text and neighbouring entries.
 */
?>
<!-- wp:group {"tagName":"article","align":"full","className":"gk-sec gk-article","layout":{"type":"default"}} -->
<article class="wp-block-group alignfull gk-sec gk-article"><!-- wp:group {"className":"gk-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group gk-pagehead"><!-- wp:post-terms {"term":"category","className":"gk-label"} /-->

<!-- wp:post-title {"level":1,"className":"gk-h1 gk-h1--page"} /-->

<!-- wp:post-date {"format":"j F Y","className":"gk-meta"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"16/9","className":"gk-article__img"} /-->

<!-- wp:post-content {"className":"gk-prose","layout":{"type":"constrained"}} /-->

<!-- wp:group {"className":"gk-article__foot","layout":{"type":"default"}} -->
<div class="wp-block-group gk-article__foot"><!-- wp:post-terms {"term":"post_tag","className":"gk-tags"} /-->

<!-- wp:group {"className":"gk-post-nav","layout":{"type":"default"}} -->
<div class="wp-block-group gk-post-nav"><!-- wp:post-navigation-link {"type":"previous","label":<?php echo wp_json_encode( genko_coach_t( 'earlier' ) ); ?>,"showTitle":true,"linkLabel":true} /-->

<!-- wp:post-navigation-link {"textAlign":"right","label":<?php echo wp_json_encode( genko_coach_t( 'later' ) ); ?>,"showTitle":true,"linkLabel":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
