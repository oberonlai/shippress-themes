<?php
/**
 * Title: Journal list: title and post grid
 * Slug: kumori-layover/tpl-journal
 * Categories: kumori-layover
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts page, archive, category and tag: a large title and a three-column grid of posts.
 */
?>
<!-- wp:group {"tagName":"section","className":"kl-sec kl-inner","layout":{"type":"default"}} -->
<section class="wp-block-group kl-sec kl-inner"><!-- wp:group {"className":"kl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group kl-wrap"><!-- wp:heading {"level":1,"className":"kl-h1 kl-h1--inner"} -->
<h1 class="wp-block-heading kl-h1 kl-h1--inner"><?php echo esc_html( kumori_layover_t( 'jr_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-body"} -->
<p class="kl-body"><?php echo esc_html( kumori_layover_t( 'jr_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":8,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"kl-posts"} -->
<div class="wp-block-query kl-posts"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"kl-post__img"} /-->

<!-- wp:post-date {"className":"kl-post__d"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"kl-post__t"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"kl-post__x"} /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
