<?php
/**
 * Title: Template: journal list
 * Slug: seiyaku-academy/tpl-home
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list for the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"className":"sy-sec sy-sec--white sy-pagehead","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white sy-pagehead"><!-- wp:group {"className":"sy-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap"><!-- wp:group {"className":"sy-panel","layout":{"type":"default"}} -->
<div class="wp-block-group sy-panel"><!-- wp:paragraph {"className":"sy-chip sy-chip--light"} -->
<p class="sy-chip sy-chip--light"><?php echo esc_html( seiyaku_academy_t( 'k6b2b5614' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--inner"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--inner"><?php echo esc_html( seiyaku_academy_t( 'kd869cbbc' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( seiyaku_academy_t( 'k2eb141e8' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-sec sy-sec--white sy-journal","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white sy-journal"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sy-rows"} -->
<div class="wp-block-query sy-rows"><!-- wp:post-template -->
<!-- wp:group {"className":"sy-jrow","layout":{"type":"default"}} -->
<div class="wp-block-group sy-jrow"><!-- wp:post-date {"format":"j F Y","className":"sy-row__date"} /-->
<!-- wp:post-terms {"term":"category","className":"sy-row__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"sy-row__title"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"sy-row__ex"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
