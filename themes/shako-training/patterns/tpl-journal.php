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
<!-- wp:group {"tagName":"section","align":"full","className":"sh-sec sh-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-sec sh-pagehead"><!-- wp:paragraph {"className":"sh-label sh-label--left"} -->
<p class="sh-label sh-label--left"><?php echo esc_html( shako_training_t( 'news_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"sh-h1 sh-h1--page"} -->
<h1 class="wp-block-heading sh-h1 sh-h1--page"><?php echo esc_html( shako_training_t( 'news_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-body"} -->
<p class="sh-body"><?php echo esc_html( shako_training_t( 'news_intro' ) ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"shako-training/tpl-archive-list"} /-->
