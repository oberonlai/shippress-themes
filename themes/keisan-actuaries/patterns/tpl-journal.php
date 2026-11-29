<?php
/**
 * Title: News: head and list
 * Slug: keisan-actuaries/tpl-journal
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, notes
 * Viewport Width: 1440
 * Inserter: no
 * Description: News page head and the post list.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kz-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kz-phead"><!-- wp:group {"className":"kz-phead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group kz-phead__panel"><!-- wp:paragraph {"className":"kz-phead__label"} -->
<p class="kz-phead__label"><?php echo esc_html( keisan_actuaries_t( 'news_label' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kz-h1 kz-h1--page kz-phead__h"} -->
<h1 class="wp-block-heading kz-h1 kz-h1--page kz-phead__h"><?php echo esc_html( keisan_actuaries_t( 'news_h' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-phead__img"} -->
<figure class="wp-block-image size-full kz-phead__img"><img src="<?php echo keisan_actuaries_img( 'window-bench.webp' ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->


<!-- wp:pattern {"slug":"keisan-actuaries/tpl-archive-list"} /-->
