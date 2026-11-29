<?php
/**
 * Title: Archive: post list
 * Slug: shako-training/tpl-archive-list
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Inserter: no
 * Description: Dated post rows with pagination.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-sec sh-list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-sec sh-list"><!-- wp:query {"queryId":2,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"sh-newslist sh-newslist--page"} -->
<div class="wp-block-query sh-newslist sh-newslist--page"><!-- wp:post-template -->
<!-- wp:group {"className":"sh-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group sh-nrow"><!-- wp:post-date {"format":"j M Y","className":"sh-nrow__d"} /-->

<!-- wp:post-terms {"term":"category","className":"sh-chip"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"sh-nrow__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":<?php echo wp_json_encode( shako_training_t( 'newer' ) ); ?>} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":<?php echo wp_json_encode( shako_training_t( 'older' ) ); ?>} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( shako_training_t( 'no_results' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
