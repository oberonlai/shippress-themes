<?php
/**
 * Title: Template: archive
 * Slug: kimeru-academy/tpl-archive
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Archive head (category, tag, search) and the list of posts.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ki-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-pagehead"><!-- wp:group {"className":"ki-in ki-in--1140","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140"><!-- wp:paragraph {"className":"ki-kicker ki-kicker--dark"} -->
<p class="ki-kicker ki-kicker--dark"><?php echo esc_html( kimeru_academy_t( 'tpl_arch_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:query-title {"type":"archive","level":1,"fontSize":"xx-large","className":"ki-pagehead__h"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ki-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec"><!-- wp:group {"className":"ki-in ki-in--960","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--960"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ki-qrows"} -->
<div class="wp-block-query ki-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"ki-qrow","layout":{"type":"default"}} -->
<div class="wp-block-group ki-qrow"><!-- wp:post-date {"format":"j M Y","className":"ki-qrow__d"} /-->
<!-- wp:post-terms {"term":"category","className":"ki-chip ki-chip--wash"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"ki-qrow__t"} /-->
<!-- wp:post-excerpt {"moreText":"","className":"ki-qrow__e"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
