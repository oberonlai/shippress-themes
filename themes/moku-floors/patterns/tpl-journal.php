<?php
/**
 * Title: Template: Journal list
 * Slug: moku-floors/tpl-journal
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Template: Journal list
 */
?>
<!-- wp:group {"className":"mk-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group mk-pagehead"><!-- wp:heading {"level":1,"className":"mk-h1 mk-h1--page"} -->
<h1 class="wp-block-heading mk-h1 mk-h1--page"><?php echo esc_html( moku_floors_t( 'i_journal_h1' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-lede mk-lede--wide"} -->
<p class="mk-lede mk-lede--wide"><?php echo esc_html( moku_floors_t( 'i_journal_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-wrap mk-listwrap","layout":{"type":"default"}} -->
<div class="wp-block-group mk-wrap mk-listwrap"><!-- wp:query {"query":{"perPage":10,"postType":"post","inherit":true},"className":"mk-list"} -->
<div class="wp-block-query mk-list"><!-- wp:post-template -->
<!-- wp:group {"className":"mk-listrow mk-listrow--thumb","layout":{"type":"default"}} -->
<div class="wp-block-group mk-listrow mk-listrow--thumb"><!-- wp:post-date {"className":"mk-listrow__d"} /--><!-- wp:post-terms {"term":"category","className":"mk-tag"} /--><!-- wp:post-title {"level":2,"isLink":true,"className":"mk-listrow__t"} /--><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"2/1","className":"mk-listrow__img"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
