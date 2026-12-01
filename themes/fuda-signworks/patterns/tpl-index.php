<?php
/**
 * Title: Template: index
 * Slug: fuda-signworks/tpl-index
 * Categories: fuda-signworks
 * Inserter: no
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"tagName":"main","className":"fs-main","layout":{"type":"default"}} -->
<main class="wp-block-group fs-main"><!-- wp:group {"className":"fs-pagehead fs-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-pagehead fs-pagehead--plain"><!-- wp:group {"className":"fs-in fs-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-pagehead__in"><!-- wp:heading {"level":1,"className":"fs-h1 fs-h1--page"} -->
<h1 class="wp-block-heading fs-h1 fs-h1--page"><?php echo wp_kses_post( fuda_signworks_t( 'kdd1ba187' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"fs-sec fs-newsrows","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull fs-sec fs-newsrows"><!-- wp:group {"className":"fs-in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"fs-list","layout":{"type":"default"}} -->
<div class="wp-block-query fs-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"fs-listrow","layout":{"type":"default"}} -->
<div class="wp-block-group fs-listrow"><!-- wp:post-date {"className":"fs-date"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"fs-h5"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( fuda_signworks_t( 'k5be125ad' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->