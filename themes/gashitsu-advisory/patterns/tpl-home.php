<?php
/**
 * Title: Template: post list
 * Slug: gashitsu-advisory/tpl-home
 * Categories: gashitsu-advisory
 * Inserter: no
 * Viewport Width: 1440
 * Description: Journal, archive, category, tag and search lists as hairline ruled rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"gs-section gs-list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull gs-section gs-list"><!-- wp:group {"className":"gs-inner","layout":{"type":"default"}} -->
<div class="wp-block-group gs-inner"><!-- wp:group {"className":"gs-bar","layout":{"type":"default"}} -->
<div class="wp-block-group gs-bar"></div>
<!-- /wp:group -->
<!-- wp:query-title {"type":"archive","className":"gs-title"} /-->
<!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"gs-posts"} -->
<div class="wp-block-query gs-posts"><!-- wp:post-template -->
<!-- wp:group {"className":"gs-post-row","layout":{"type":"default"}} -->
<div class="wp-block-group gs-post-row"><!-- wp:post-date {"className":"gs-post-row__d"} /-->
<!-- wp:post-terms {"term":"category","className":"gs-chip gs-post-row__c"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"gs-post-row__t"} /-->
<!-- wp:post-excerpt {"excerptLength":28,"moreText":"Read →","className":"gs-post-row__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
