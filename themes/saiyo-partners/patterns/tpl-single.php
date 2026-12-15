<?php
/**
 * Title: Template: single post
 * Slug: saiyo-partners/tpl-single
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post head, featured image and content.
 */
?>
<!-- wp:group {"className":"sy-single","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-single"><!-- wp:group {"className":"sy-in sy-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-in--760"><!-- wp:post-date {"format":"j F Y","className":"sy-label"} /-->
<!-- wp:post-title {"level":1,"className":"sy-h2"} /-->
<!-- wp:post-featured-image {"aspectRatio":"4/5","className":"sy-frame"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"category","className":"sy-label"} /--><!-- wp:paragraph {"className":"sy-link"} -->
<p class="sy-link"><a href="/journal/"><?php echo esc_html( saiyo_partners_t( 'post_back' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
