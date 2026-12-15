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
<!-- /wp:group --><!-- wp:group {"className":"sy-sec sy-sec--ground sy-journal","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--ground sy-journal"><!-- wp:group {"className":"sy-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sy-jquery"} -->
<div class="wp-block-query sy-jquery"><!-- wp:post-template {"className":"sy-cards sy-cards--posts"} -->
<!-- wp:group {"className":"sy-card sy-card--post","layout":{"type":"default"}} -->
<div class="wp-block-group sy-card sy-card--post"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","className":"sy-card__img"} /-->
<!-- wp:group {"className":"sy-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group sy-card__body"><!-- wp:post-terms {"term":"category","className":"sy-chip sy-chip--a"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"sy-card__h"} /-->
<!-- wp:post-excerpt {"excerptLength":28,"showMoreOnNewLine":false,"className":"sy-card__p"} /-->
<!-- wp:read-more {"content":"<?php echo esc_attr( seiyaku_academy_t( 'k0c68dc25' ) ); ?>","className":"sy-pill"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"sy-body"} -->
<p class="sy-body"><?php echo esc_html( seiyaku_academy_t( 'k1dbe8081' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
