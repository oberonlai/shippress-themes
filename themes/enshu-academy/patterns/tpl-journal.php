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
<!-- wp:group {"tagName":"section","align":"full","className":"ea-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ea-ihead"><!-- wp:group {"className":"ea-ihead__stage","layout":{"type":"default"}} -->
<div class="wp-block-group ea-ihead__stage"><!-- wp:group {"className":"ea-ihead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ea-ihead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ea-ihead__fig"} -->
<figure class="wp-block-image size-full ea-ihead__fig"><img src="<?php echo enshu_academy_img( 'img-08.webp' ); ?>" alt="<?php echo enshu_academy_a( 'alt_img08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-ticks ea-ticks--inner ea-ticks--n3","layout":{"type":"default"}} -->
<div class="wp-block-group ea-ticks ea-ticks--inner ea-ticks--n3"><!-- wp:list {"ordered":true,"className":"ea-ticks__list"} -->
<ol class="wp-block-list ea-ticks__list"><!-- wp:list-item -->
<li><a href="<?php echo enshu_academy_url( '/cohorts/' ); ?>"><span><?php echo esc_html( enshu_academy_t( 'j_tk0' ) ); ?></span></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo enshu_academy_url( '/scenarios/' ); ?>"><span><?php echo esc_html( enshu_academy_t( 'j_tk1' ) ); ?></span></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="#journal-list"><span><?php echo esc_html( enshu_academy_t( 'j_tk2' ) ); ?></span></a></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-ihead__text","layout":{"type":"default"}} -->
<div class="wp-block-group ea-ihead__text"><!-- wp:group {"className":"ea-head","layout":{"type":"default"}} -->
<div class="wp-block-group ea-head"><!-- wp:paragraph {"className":"ea-num"} -->
<p class="ea-num"><?php echo esc_html( enshu_academy_t( 'num_09' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ea-word ea-word--page"} -->
<h1 class="wp-block-heading ea-word ea-word--page"><?php echo esc_html( enshu_academy_t( 'journal_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-sub ea-sub--intro"} -->
<p class="ea-sub ea-sub--intro"><?php echo esc_html( enshu_academy_t( 'j_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","anchor":"journal-list","className":"ea-sec ea-list","layout":{"type":"default"}} -->
<section id="journal-list" class="wp-block-group alignfull ea-sec ea-list"><!-- wp:query {"queryId":3,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"ea-posts"} -->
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
