<?php
/**
 * Title: Template: single
 * Slug: akinai-cohort/tpl-single
 * Categories: akinai-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post.
 */
?>
<!-- wp:group {"className":"ak-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull ak-pagehead"><!-- wp:group {"className":"ak-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group ak-pagehead__text"><!-- wp:post-terms {"term":"category","className":"ak-label"} /-->
<!-- wp:post-title {"level":1,"className":"ak-h1 ak-h1--inner"} /-->
<!-- wp:post-date {"format":"<?php echo esc_attr( akinai_cohort_t( 'date_fmt' ) ); ?>","className":"ak-lead"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ak-page ak-article","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group ak-page ak-article"><!-- wp:post-content {"className":"ak-post__body","layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"ak-tags"} /--></section>
<!-- /wp:group -->
