<?php
/**
 * Title: Template: journal list
 * Slug: henshu-studio/tpl-home
 * Categories: henshu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-pagehead"><!-- wp:group {"className":"hs-pagehead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pagehead__panel"><!-- wp:paragraph {"className":"hs-eyebrow hs-eyebrow--light"} -->
<p class="hs-eyebrow hs-eyebrow--light">Journal</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hs-pagehead__h1"} -->
<h1 class="wp-block-heading hs-pagehead__h1">Notes from the studio</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-lede"} -->
<p class="hs-lede">The journal is a dated list of notes from the studio. Each row shows a date, a category and a title. The notes cover press, titles and process.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hs-pagehead__photo","layout":{"type":"default"}} -->
<div class="wp-block-group hs-pagehead__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hs-pagehead__img"} -->
<figure class="wp-block-image size-full hs-pagehead__img"><img src="<?php echo henshu_studio_img( 'img-16.webp' ); ?>" alt="Shrink-wrapped stacks of a finished printed issue on a pallet at the print works."/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"hs-journal","layout":{"type":"default"}} -->
<section class="wp-block-group hs-journal"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"hs-rows"} -->
<div class="wp-block-query hs-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"hs-row","layout":{"type":"default"}} -->
<div class="wp-block-group hs-row"><!-- wp:post-date {"format":"j F Y","className":"hs-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"hs-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"hs-row__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
</section>
<!-- /wp:group -->
