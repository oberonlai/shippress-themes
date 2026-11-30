<?php
/**
 * Title: Journal list: title and tile grid
 * Slug: ukifune-hotel/tpl-journal
 * Categories: ukifune-hotel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts page, archive, category and tag: a title and a three-across grid of photograph tiles.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"uk-block uk-inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull uk-block uk-inner"><!-- wp:group {"className":"uk-box uk-box--960","layout":{"type":"default"}} -->
<div class="wp-block-group uk-box uk-box--960"><!-- wp:heading {"level":1,"className":"uk-h1 uk-h1--inner"} -->
<h1 class="wp-block-heading uk-h1 uk-h1--inner"><?php echo esc_html( ukifune_hotel_t( 'journal_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"uk-journal-intro"} -->
<p class="uk-journal-intro"><?php echo esc_html( ukifune_hotel_t( 'journal_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":8,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"uk-posts"} -->
<div class="wp-block-query uk-posts"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"uk-ptile","layout":{"type":"default"}} -->
<div class="wp-block-group uk-ptile"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"5/4","className":"uk-post__img"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"uk-ptile__t"} /-->

<!-- wp:post-date {"className":"uk-post__d"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"uk-copy"} -->
<p class="uk-copy"><?php echo esc_html( ukifune_hotel_t( 'journal_none' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
