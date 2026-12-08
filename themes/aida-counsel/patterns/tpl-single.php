<?php
/**
 * Title: Template: single note
 * Slug: aida-counsel/tpl-single
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: One note: the post title in caps, the date and category, the featured photograph and the text.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-head ac-head--single","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-head ac-head--single"><!-- wp:group {"className":"ac-in ac-head__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-head__in"><!-- wp:post-terms {"term":"category","className":"ac-micro"} /-->
<!-- wp:post-title {"level":1,"fontSize":"xx-large","className":"ac-h1 ac-h1--inner"} /-->
<!-- wp:post-date {"format":"j F Y","className":"ac-micro"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"article","align":"full","className":"ac-sec ac-single","layout":{"type":"default"}} -->
<article class="wp-block-group alignfull ac-sec ac-single"><!-- wp:group {"className":"ac-in ac-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-in--760"><!-- wp:post-featured-image {"aspectRatio":"3/2"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","prefix":"","className":"ac-micro ac-tags"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
