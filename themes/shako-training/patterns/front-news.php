<?php
/**
 * Title: Home: stories and notices
 * Slug: shako-training/front-news
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Description: Tab-look filter bar over a dated post list with pastel category chips, and a story card with a certificate illustration.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"news","className":"sh-sec sh-news","layout":{"type":"default"}} -->
<section id="news" class="wp-block-group alignfull sh-sec sh-news"><!-- wp:group {"className":"sh-titlebox","layout":{"type":"default"}} -->
<div class="wp-block-group sh-titlebox"><!-- wp:heading {"level":2,"className":"sh-title"} -->
<h2 class="wp-block-heading sh-title"><?php echo esc_html( shako_training_t( 'news_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-label"} -->
<p class="sh-label"><?php echo esc_html( shako_training_t( 'news_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-news__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sh-news__grid"><!-- wp:group {"className":"sh-news__list","layout":{"type":"default"}} -->
<div class="wp-block-group sh-news__list"><!-- wp:group {"className":"sh-tabs","layout":{"type":"default"}} -->
<div class="wp-block-group sh-tabs"><!-- wp:paragraph {"className":"sh-tab is-on"} -->
<p class="sh-tab is-on"><a href="<?php echo shako_training_url( '/news/' ); ?>"><?php echo esc_html( shako_training_t( 'tab_all' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-tab"} -->
<p class="sh-tab"><a href="<?php echo shako_training_url( '/category/intakes/' ); ?>"><?php echo esc_html( shako_training_t( 'tab_intakes' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-tab"} -->
<p class="sh-tab"><a href="<?php echo shako_training_url( '/category/stories/' ); ?>"><?php echo esc_html( shako_training_t( 'tab_stories' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-tab"} -->
<p class="sh-tab"><a href="<?php echo shako_training_url( '/category/employers/' ); ?>"><?php echo esc_html( shako_training_t( 'tab_employers' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":11,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"sh-newslist"} -->
<div class="wp-block-query sh-newslist"><!-- wp:post-template -->
<!-- wp:group {"className":"sh-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group sh-nrow"><!-- wp:post-date {"format":"j M Y","className":"sh-nrow__d"} /-->

<!-- wp:post-terms {"term":"category","className":"sh-chip"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"sh-nrow__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-story","layout":{"type":"default"}} -->
<div class="wp-block-group sh-story"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-story__img"} -->
<figure class="wp-block-image size-full sh-story__img"><img src="<?php echo shako_training_img( 'certificate.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p17' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"sh-story__body","layout":{"type":"default"}} -->
<div class="wp-block-group sh-story__body"><!-- wp:paragraph {"className":"sh-story__k"} -->
<p class="sh-story__k"><?php echo esc_html( shako_training_t( 'story_k' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-story__t"} -->
<p class="sh-story__t"><?php echo esc_html( shako_training_t( 'story_t' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-story__go"} -->
<p class="sh-story__go"><a href="<?php echo shako_training_url( '/stories/' ); ?>"><?php echo esc_html( shako_training_t( 'story_cta' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
