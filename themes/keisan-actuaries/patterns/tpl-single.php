<?php
/**
 * Title: Post
 * Slug: keisan-actuaries/tpl-single
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, notes
 * Viewport Width: 1440
 * Inserter: no
 * Description: Category, title, date, the featured illustration, the text and neighbouring posts.
 */
?>
<!-- wp:group {"tagName":"article","align":"full","className":"kz-sec kz-article","layout":{"type":"default"}} -->
<article class="wp-block-group alignfull kz-sec kz-article"><!-- wp:group {"className":"kz-pagehead kz-pagehead--post","layout":{"type":"default"}} -->
<div class="wp-block-group kz-pagehead kz-pagehead--post"><!-- wp:post-terms {"term":"category","className":"kz-chip"} /-->

<!-- wp:post-title {"level":1,"className":"kz-h1 kz-h1--page"} /-->

<!-- wp:post-date {"format":"j F Y","className":"kz-nrow__d"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"2/1","className":"kz-feature"} /-->

<!-- wp:post-content {"className":"kz-prose","layout":{"type":"constrained"}} /-->

<!-- wp:group {"className":"kz-article__foot","layout":{"type":"default"}} -->
<div class="wp-block-group kz-article__foot"><!-- wp:post-terms {"term":"post_tag","className":"kz-tags"} /-->

<!-- wp:group {"className":"kz-postnav","layout":{"type":"default"}} -->
<div class="wp-block-group kz-postnav"><!-- wp:post-navigation-link {"type":"previous","label":<?php echo wp_json_encode( keisan_actuaries_t( 'earlier' ) ); ?>,"showTitle":true,"linkLabel":true} /-->

<!-- wp:post-navigation-link {"textAlign":"right","label":<?php echo wp_json_encode( keisan_actuaries_t( 'later' ) ); ?>,"showTitle":true,"linkLabel":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
