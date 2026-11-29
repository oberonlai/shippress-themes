<?php
/**
 * Title: Search results
 * Slug: shako-training/tpl-search
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Inserter: no
 * Description: Search head and results.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-sec sh-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-sec sh-pagehead"><!-- wp:paragraph {"className":"sh-label sh-label--left"} -->
<p class="sh-label sh-label--left"><?php echo esc_html( shako_training_t( 's_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"search","className":"sh-h1 sh-h1--page"} /-->

<!-- wp:search {"label":<?php echo wp_json_encode( shako_training_t( 's_label' ) ); ?>,"showLabel":false,"buttonText":<?php echo wp_json_encode( shako_training_t( 's_btn' ) ); ?>,"className":"sh-search"} /--></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"shako-training/tpl-archive-list"} /-->
