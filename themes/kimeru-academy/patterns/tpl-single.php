<?php
/**
 * Title: Template: single post
 * Slug: kimeru-academy/tpl-single
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Category chip, title, date, featured image, content and tags.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ki-sec ki-single","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-single"><!-- wp:group {"className":"ki-in ki-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--760"><!-- wp:post-terms {"term":"category","className":"ki-chip ki-chip--wash"} /-->
<!-- wp:post-title {"level":1,"fontSize":"xx-large","className":"ki-single__h"} /-->
<!-- wp:post-date {"format":"j M Y","className":"ki-qrow__d"} /-->
<!-- wp:post-featured-image {"className":"ki-single__img"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","prefix":"","className":"ki-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
