<?php
/**
 * Title: Journal list: title and post grid
 * Slug: tanmono-fabrics/tpl-journal
 * Categories: tanmono-fabrics
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts page, archive, category and tag: a large title and a three-column grid of posts.
 */
?>
<!-- wp:group {"tagName":"section","className":"tf-sec tf-inner","layout":{"type":"default"}} -->
<section class="wp-block-group tf-sec tf-inner"><!-- wp:group {"className":"tf-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap"><!-- wp:heading {"level":1,"className":"tf-h1 tf-h1--inner"} -->
<h1 class="wp-block-heading tf-h1 tf-h1--inner"><?php echo esc_html( tanmono_fabrics_t( 'jl_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'jl_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":8,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"tf-posts-q"} -->
<div class="wp-block-query tf-posts-q"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"tf-post__img"} /-->

<!-- wp:post-date {"className":"tf-post__d"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"tf-post__t"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"tf-post__x"} /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->

<!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'journal_h1' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'journal_b1_1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'journal_b1_2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'journal_b1_3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'journal_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'journal_b2_1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'journal_b2_2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'journal_b2_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
