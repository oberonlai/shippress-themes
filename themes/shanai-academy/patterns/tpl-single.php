<?php
/**
 * Title: Template: single post
 * Slug: shanai-academy/tpl-single
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post head with title, date and categories, featured image and the content.
 */
?>
<!-- wp:group {"className":"sa-sec sa-single","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-single"><!-- wp:group {"className":"sa-in sa-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-in--760"><!-- wp:post-date {"format":"j F Y","className":"sa-label"} /-->
<!-- wp:post-title {"level":1,"className":"sa-h2"} /-->
<!-- wp:post-featured-image {"aspectRatio":"3/2","className":"sa-frame"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"category","className":"sa-label"} /-->
<!-- wp:paragraph {"className":"sa-link"} -->
<p class="sa-link"><a href="/journal/"><?php echo esc_html( shanai_academy_t( 'post_back' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
