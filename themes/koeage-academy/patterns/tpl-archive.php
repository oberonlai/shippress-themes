<?php
/**
 * Title: Template: archive, category, tag, search
 * Slug: koeage-academy/tpl-archive
 * Categories: koeage-academy
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Pale panel with the archive title, then text rows for the posts.
 */
?>
<!-- wp:group {"tagName":"main","className":"ka-main","layout":{"type":"default"}} -->
<main class="wp-block-group ka-main"><!-- wp:group {"tagName":"section","align":"full","className":"ka-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-phead"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:query-title {"level":1,"className":"ka-h1"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-archive","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-archive"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ka-jlist","layout":{"type":"default"}} -->
<div class="wp-block-query ka-jlist"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:post-date {"className":"ka-jdate"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"ka-jtitle"} /-->

<!-- wp:post-excerpt {"excerptLength":28,"className":"ka-jex"} /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
