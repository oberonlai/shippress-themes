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
<!-- wp:group {"tagName":"section","align":"full","className":"sh-sec sh-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-sec sh-pagehead"><!-- wp:paragraph {"className":"sh-label sh-label--left"} -->
<p class="sh-label sh-label--left"><?php echo esc_html( shako_training_t( 'archive' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"sh-h1 sh-h1--page"} /-->

<!-- wp:term-description {"className":"sh-body"} /--></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"shako-training/tpl-archive-list"} /-->
