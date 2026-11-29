<?php
/**
 * Title: Archive: post list
 * Slug: keisan-actuaries/tpl-archive-list
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, notes
 * Viewport Width: 1440
 * Inserter: no
 * Description: Dated post rows with pagination.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kz-sec kz-list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kz-sec kz-list"><!-- wp:query {"queryId":2,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"kz-newslist kz-newslist--page"} -->
<div class="wp-block-query kz-newslist kz-newslist--page"><!-- wp:post-template -->
<!-- wp:group {"className":"kz-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group kz-nrow"><!-- wp:post-date {"format":"j M Y","className":"kz-nrow__d"} /-->

<!-- wp:post-terms {"term":"category","className":"kz-chip"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"kz-nrow__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":<?php echo wp_json_encode( keisan_actuaries_t( 'newer' ) ); ?>} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":<?php echo wp_json_encode( keisan_actuaries_t( 'older' ) ); ?>} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( keisan_actuaries_t( 'no_results' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
