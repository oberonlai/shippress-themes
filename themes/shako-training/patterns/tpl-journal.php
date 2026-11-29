<?php
/**
 * Title: News: head and list
 * Slug: shako-training/tpl-journal
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Inserter: no
 * Description: News page head and the post list.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-phead"><!-- wp:group {"className":"sh-phead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sh-phead__panel"><!-- wp:paragraph {"className":"sh-phead__label"} -->
<p class="sh-phead__label"><?php echo esc_html( shako_training_t( 'news_label' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"sh-h1 sh-h1--page sh-phead__h"} -->
<h1 class="wp-block-heading sh-h1 sh-h1--page sh-phead__h"><?php echo esc_html( shako_training_t( 'news_h' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-phead__img"} -->
<figure class="wp-block-image size-full sh-phead__img"><img src="<?php echo shako_training_img( 'card-stacker.webp' ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"shako-training/front-intake"} /-->

<!-- wp:pattern {"slug":"shako-training/tpl-archive-list"} /-->
