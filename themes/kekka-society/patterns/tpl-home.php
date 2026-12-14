<?php
/**
 * Title: Template: posts page
 * Slug: kekka-society/tpl-home
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Notes list.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--head"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:heading {"level":1,"className":"kk-h1"} -->
<h1 class="wp-block-heading kk-h1"><?php echo esc_html( kekka_society_t( 'tpl_notes' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--list"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:group {"className":"kk-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group kk-sheet"><!-- wp:query {"queryId":3,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"kk-rows"} -->
<div class="wp-block-query kk-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"kk-row","layout":{"type":"default"}} -->
<div class="wp-block-group kk-row"><!-- wp:group {"className":"kk-row__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group kk-row__meta"><!-- wp:post-date {"format":"Y.m.d","className":"kk-row__d"} /--><!-- wp:post-terms {"term":"category","className":"kk-chip"} /--></div>
<!-- /wp:group --><!-- wp:post-title {"isLink":true,"level":3,"className":"kk-row__t"} /--><!-- wp:post-excerpt {"excerptLength":28,"className":"kk-row__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kekka_society_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
