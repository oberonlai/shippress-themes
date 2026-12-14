<?php
/**
 * Title: Template: journal listing
 * Slug: shanai-academy/tpl-archive
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ruled head and ruled rows of posts.
 */
?>
<!-- wp:group {"className":"sa-phead sa-phead--one","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-phead sa-phead--one"><!-- wp:group {"className":"sa-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-phead__grid"><!-- wp:heading {"level":1,"className":"sa-phead__h"} -->
<h1 class="wp-block-heading sa-phead__h"><span class="sa-phead__l"><?php echo esc_html( shanai_academy_t( 'ph_journal' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-in sa-phead__lead","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-phead__lead"><!-- wp:paragraph {"className":"sa-lead sa-lead--dark"} -->
<p class="sa-lead sa-lead--dark"><?php echo esc_html( shanai_academy_t( 'journal_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-sec sa-listing","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-listing"><!-- wp:group {"className":"sa-in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sa-qrows"} -->
<div class="wp-block-query sa-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"sa-prow","layout":{"type":"default"}} -->
<div class="wp-block-group sa-prow"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"sa-prow__img"} /--><!-- wp:group {"className":"sa-prow__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sa-prow__txt"><!-- wp:post-date {"format":"j M Y","className":"sa-label"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"sa-prow__t"} /-->
<!-- wp:post-excerpt {"excerptLength":26,"className":"sa-prow__x"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
