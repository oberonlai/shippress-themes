<?php
/**
 * Title: Template: single
 * Slug: baitai-desk/tpl-single
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post.
 */
?>
<!-- wp:group {"className":"bd-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull bd-pagehead"><!-- wp:group {"className":"bd-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-pagehead__text"><!-- wp:post-terms {"term":"category","className":"bd-micro"} /-->
<!-- wp:post-title {"level":1,"className":"bd-h1 bd-h1--inner"} /-->
<!-- wp:post-date {"format":"<?php echo esc_attr( baitai_desk_t( 'date_fmt' ) ); ?>","className":"bd-lead"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"bd-page bd-article","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group bd-page bd-article"><!-- wp:post-content {"className":"bd-post__body","layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"bd-tags"} /--></section>
<!-- /wp:group -->
