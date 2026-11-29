<?php
/**
 * Title: Archive: head and list
 * Slug: shako-training/tpl-archive
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Inserter: no
 * Description: Archive title with the term description, then dated rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-phead"><!-- wp:group {"className":"sh-phead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sh-phead__panel"><!-- wp:paragraph {"className":"sh-phead__label"} -->
<p class="sh-phead__label"><?php echo esc_html( shako_training_t( 'archive' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"sh-h1 sh-h1--page sh-phead__h"} /--></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-phead__img"} -->
<figure class="wp-block-image size-full sh-phead__img"><img src="<?php echo shako_training_img( 'card-stacker.webp' ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"shako-training/front-intake"} /-->

<!-- wp:pattern {"slug":"shako-training/tpl-archive-list"} /-->
