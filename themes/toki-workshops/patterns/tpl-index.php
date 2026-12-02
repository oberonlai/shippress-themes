<?php
/**
 * Title: Template: tpl-index
 * Slug: toki-workshops/tpl-index
 * Categories: toki-workshops
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Listing template: night heading band and dated hairline rows.
 */
?>
<!-- wp:group {"tagName":"main","className":"tk-main","layout":{"type":"default"}} -->
<main class="wp-block-group tk-main"><!-- wp:group {"className":"tk-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead"><!-- wp:group {"className":"tk-wide tk-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-phead__in"><!-- wp:heading {"level":1,"className":"tk-h1 tk-h1--page"} -->
<h1 class="wp-block-heading tk-h1 tk-h1--page"><?php echo esc_html( toki_workshops_t( 't_news' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-sec"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"tk-list","layout":{"type":"default"}} -->
<div class="wp-block-query tk-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"tk-row tk-row--post","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--post"><!-- wp:post-date {"className":"tk-row__d"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"tk-row__h"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( toki_workshops_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
