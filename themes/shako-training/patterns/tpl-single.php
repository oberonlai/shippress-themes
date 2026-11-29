<?php
/**
 * Title: Post
 * Slug: shako-training/tpl-single
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Inserter: no
 * Description: Category, title, date, the featured illustration, the text and neighbouring posts.
 */
?>
<!-- wp:group {"tagName":"article","align":"full","className":"sh-sec sh-article","layout":{"type":"default"}} -->
<article class="wp-block-group alignfull sh-sec sh-article"><!-- wp:group {"className":"sh-pagehead sh-pagehead--post","layout":{"type":"default"}} -->
<div class="wp-block-group sh-pagehead sh-pagehead--post"><!-- wp:post-terms {"term":"category","className":"sh-chip"} /-->

<!-- wp:post-title {"level":1,"className":"sh-h1 sh-h1--page"} /-->

<!-- wp:post-date {"format":"j F Y","className":"sh-nrow__d"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"2/1","className":"sh-feature"} /-->

<!-- wp:post-content {"className":"sh-prose","layout":{"type":"constrained"}} /-->

<!-- wp:group {"className":"sh-article__foot","layout":{"type":"default"}} -->
<div class="wp-block-group sh-article__foot"><!-- wp:post-terms {"term":"post_tag","className":"sh-tags"} /-->

<!-- wp:group {"className":"sh-postnav","layout":{"type":"default"}} -->
<div class="wp-block-group sh-postnav"><!-- wp:post-navigation-link {"type":"previous","label":<?php echo wp_json_encode( shako_training_t( 'earlier' ) ); ?>,"showTitle":true,"linkLabel":true} /-->

<!-- wp:post-navigation-link {"textAlign":"right","label":<?php echo wp_json_encode( shako_training_t( 'later' ) ); ?>,"showTitle":true,"linkLabel":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
