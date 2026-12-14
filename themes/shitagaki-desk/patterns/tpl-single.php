<?php
/**
 * Title: Template: single note
 * Slug: shitagaki-desk/tpl-single
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-pagehead"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:post-date {"format":"j M Y","className":"sd-date"} /--><!-- wp:post-title {"level":1,"className":"sd-name sd-name--inner sd-name--post"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-about","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-about"><!-- wp:group {"className":"sd-in sd-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in sd-in--760"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"sd-photo"} /--><!-- wp:post-content {"layout":{"type":"default"}} /--><!-- wp:post-terms {"term":"post_tag","className":"sd-chiprow"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-end","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-end"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:buttons {"className":"sd-btns"} -->
<div class="wp-block-buttons sd-btns"><!-- wp:button {"className":"sd-cta"} -->
<div class="wp-block-button sd-cta"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( shitagaki_desk_t( 'cta_review' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
