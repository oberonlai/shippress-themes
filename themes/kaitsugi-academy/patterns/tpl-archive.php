<?php
/**
 * Title: Template: archive
 * Slug: kaitsugi-academy/tpl-archive
 * Categories: kaitsugi-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Template: archive list
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-sec--white ka-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-sec--white ka-sec--page"><!-- wp:group {"className":"ka-in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-in"><!-- wp:query-title {"type":"archive","level":1,"className":"ka-h1 ka-h1--inner"} /-->
<!-- wp:query {"queryId":2,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ka-qrows"} -->
<div class="wp-block-query ka-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"ka-note-row","layout":{"type":"default"}} -->
<div class="wp-block-group ka-note-row"><!-- wp:post-date {"format":"Y-m-d","className":"ka-note-row__d"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"ka-note-row__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
