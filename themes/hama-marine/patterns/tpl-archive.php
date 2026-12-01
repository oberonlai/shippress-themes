<?php
/**
 * Title: Template: archive
 * Slug: hama-marine/tpl-archive
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Inserter: no
 * Description: Template: archive
 */
?>
<!-- wp:group {"className":"hm-main","tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group hm-main"><!-- wp:group {"className":"hm-pagehead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-pagehead"><!-- wp:group {"className":"hm-in","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in"><!-- wp:query-title {"type":"archive","level":1,"className":"hm-h1 hm-h1--page"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec"><!-- wp:group {"className":"hm-in","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in"><!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"hm-list","layout":{"type":"default"}} -->
<div class="wp-block-query hm-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"hm-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-nrow"><!-- wp:post-date {"format":"Y.m.d","className":"hm-nrow__date"} /-->

<!-- wp:post-terms {"term":"category","className":"hm-nrow__cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"hm-nrow__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( hama_marine_t( 'tpl_nores' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
