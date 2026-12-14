<?php
/**
 * Title: Template: archive
 * Slug: shitagaki-desk/tpl-archive
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Archive listing with a stepped head.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-pagehead"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:query-title {"type":"archive","level":1,"className":"sd-name sd-name--inner sd-name--archive"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-listing"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sd-qrows"} -->
<div class="wp-block-query sd-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"sd-prow","layout":{"type":"default"}} -->
<div class="wp-block-group sd-prow"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"sd-prow__img"} /--><!-- wp:group {"className":"sd-prow__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sd-prow__txt"><!-- wp:post-date {"format":"j M Y","className":"sd-date"} /--><!-- wp:post-title {"isLink":true,"level":2,"className":"sd-prow__t"} /--><!-- wp:post-excerpt {"excerptLength":26,"className":"sd-prow__x"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --><!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
