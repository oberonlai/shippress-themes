<?php
/**
 * Title: Journal: head and list
 * Slug: enshu-academy/tpl-journal
 * Categories: enshu-academy
 * Keywords: college, apprenticeship, electrical
 * Viewport Width: 1440
 * Inserter: no
 * Description: Journal page head with a serif title, then ruled topic rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ea-sec ea-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ea-sec ea-pagehead"><!-- wp:paragraph {"className":"ea-label"} -->
<p class="ea-label"><?php echo esc_html( enshu_academy_t( 'archive' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ea-h1 ea-h1--page"} -->
<h1 class="wp-block-heading ea-h1 ea-h1--page"><?php echo esc_html( enshu_academy_t( 'journal_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-lede ea-lede--page"} -->
<p class="ea-lede ea-lede--page"><?php echo esc_html( enshu_academy_t( 'j_intro' ) ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ea-sec ea-list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ea-sec ea-list"><!-- wp:query {"queryId":3,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"ea-posts"} -->
<div class="wp-block-query ea-posts"><!-- wp:post-template -->
<!-- wp:group {"className":"ea-post","layout":{"type":"default"}} -->
<div class="wp-block-group ea-post"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"ea-post__photo"} /-->

<!-- wp:group {"className":"ea-post__text","layout":{"type":"default"}} -->
<div class="wp-block-group ea-post__text"><!-- wp:post-title {"level":3,"isLink":true,"className":"ea-post__title"} /-->

<!-- wp:group {"className":"ea-post__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group ea-post__meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date {"format":"j F Y"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":<?php echo wp_json_encode( enshu_academy_t( 'newer' ) ); ?>} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":<?php echo wp_json_encode( enshu_academy_t( 'older' ) ); ?>} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( enshu_academy_t( 'no_results' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
