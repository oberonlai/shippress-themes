<?php
/**
 * Title: Template: search
 * Slug: senryaku-partners/tpl-search
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Search results.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ihead"><!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"sk-h1"} -->
<h1 class="wp-block-heading sk-h1 has-xx-large-font-size"><?php echo esc_html( senryaku_partners_t( 'tpl_search_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","className":"sk-search"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-listing"><!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sk-qlist"} -->
<div class="wp-block-query sk-qlist"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"sk-pcard","layout":{"type":"default"}} -->
<div class="wp-block-group sk-pcard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"sk-pcard__img"} /-->
<!-- wp:post-terms {"term":"category","className":"sk-chip sk-chip--red"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"sk-pcard__t"} /-->
<!-- wp:post-date {"format":"j M Y","className":"sk-pcard__d"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
