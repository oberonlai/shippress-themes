<?php
/**
 * Title: Template: search
 * Slug: naibu-forum/tpl-search
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Search head and results.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-phead","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-phead"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:heading {"level":1,"fontSize":"display-l","className":"nf-h1 nf-h1--page"} -->
<h1 class="wp-block-heading nf-h1 nf-h1--page has-display-l-font-size"><?php echo esc_html( naibu_forum_t( 'search_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","className":"nf-search"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--cool","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--cool"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"nf-feed--page"} -->
<div class="wp-block-query nf-feed--page"><!-- wp:post-template {"className":"nf-rows"} -->
<!-- wp:group {"className":"nf-row","layout":{"type":"default"}} -->
<div class="wp-block-group nf-row"><!-- wp:post-date {"format":"D j M","className":"nf-row__d"} /--><!-- wp:post-terms {"term":"category","className":"nf-pill nf-pill--s"} /--><!-- wp:post-title {"level":3,"isLink":true,"className":"nf-row__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"nf-pager"} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
