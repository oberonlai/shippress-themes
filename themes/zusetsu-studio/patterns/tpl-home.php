<?php
/**
 * Title: Template: notes
 * Slug: zusetsu-studio/tpl-home
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: notes listing.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--pagehead"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"zs-h1 zs-h1--inner"} -->
<h1 class="wp-block-heading zs-h1 zs-h1--inner has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'tpl_notes_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-sub","fontSize":"lead"} -->
<p class="zs-sub has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'tpl_notes_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-listing"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"zs-qrows"} -->
<div class="wp-block-query zs-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"zs-row","layout":{"type":"default"}} -->
<div class="wp-block-group zs-row"><!-- wp:post-date {"format":"j M Y","className":"zs-date"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"zs-row__t"} /-->
<!-- wp:post-excerpt {"excerptLength":26,"className":"zs-row__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
