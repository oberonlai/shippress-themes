<?php
/**
 * Title: Template: single post
 * Slug: todoke-workshops/tpl-single
 * Categories: todoke-workshops
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single note with the category, title and date above the text.
 */
?>
<!-- wp:group {"className":"td-head__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group td-head__photo sp-parallax"><!-- wp:post-featured-image {"sizeSlug":"full","className":"td-head__img"} /--></div>
<!-- /wp:group --><!-- wp:group {"className":"td-phead td-phead--post","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull td-phead td-phead--post"><!-- wp:group {"className":"td-in","layout":{"type":"default"}} -->
<div class="wp-block-group td-in"><!-- wp:post-terms {"term":"category","className":"td-eyebrow"} /--><!-- wp:post-title {"level":1,"className":"td-h1 td-h1--inner"} /--><!-- wp:post-date {"format":"<?php echo esc_attr( todoke_workshops_t( 'date_fmt' ) ); ?>","className":"td-cap"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"td-sec td-article","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull td-sec td-article"><!-- wp:group {"className":"td-in td-in--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group td-in td-in--narrow"><!-- wp:post-content {"className":"td-post__body","layout":{"type":"default"}} /--><!-- wp:post-terms {"term":"post_tag","className":"td-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
