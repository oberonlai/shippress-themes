<?php
/**
 * Title: Template: search
 * Slug: kekka-society/tpl-search
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Search results.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--head"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:query-title {"type":"search","level":1,"className":"kk-h1"} /-->
<!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","className":"kk-search"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--list","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--list"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:group {"className":"kk-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group kk-sheet"><!-- wp:query {"queryId":5,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"kk-rows"} -->
<div class="wp-block-query kk-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"kk-row","layout":{"type":"default"}} -->
<div class="wp-block-group kk-row"><!-- wp:post-title {"isLink":true,"level":3,"className":"kk-row__t"} /--><!-- wp:post-excerpt {"excerptLength":28,"className":"kk-row__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kekka_society_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
