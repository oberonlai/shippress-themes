<?php
/**
 * Title: Template: single
 * Slug: tenji-studio/tpl-single
 * Categories: tenji-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tj-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:html -->
<span class="tj-dim tj-dim--full" aria-hidden="true"><i>1240</i></span>
<!-- /wp:html --><!-- wp:post-terms {"term":"category","className":"tj-micro"} /-->
<!-- wp:post-title {"level":1,"className":"tj-bar-h tj-bar-h--page"} /-->
<!-- wp:post-date {"format":"<?php echo esc_attr( tenji_studio_t( 'date_fmt' ) ); ?>","className":"tj-lead tj-lead--page"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"tj-sec tj-sec--night tj-article","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull tj-sec tj-sec--night tj-article"><!-- wp:group {"className":"tj-in tj-prose","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-prose"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"tj-photo"} /-->
<!-- wp:post-content {"className":"tj-post__body","layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"tj-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
