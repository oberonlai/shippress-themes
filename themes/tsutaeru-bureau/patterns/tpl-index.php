<?php
/**
 * Title: Template: notes list
 * Slug: tsutaeru-bureau/tpl-index
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink opener and a white panel with the post list.
 */
?>
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":1,"className":"tb-opener__t"} -->
<h1 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_archive_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_notes_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel">
<!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"tb-query"} -->
<div class="wp-block-query tb-query"><!-- wp:post-template -->
<!-- wp:group {"className":"tb-qrow","layout":{"type":"default"}} -->
<div class="wp-block-group tb-qrow"><!-- wp:post-date {"className":"tb-qrow__d"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"tb-qrow__t"} /-->
<!-- wp:post-excerpt {"className":"tb-qrow__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
