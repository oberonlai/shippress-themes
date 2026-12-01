<?php
/**
 * Title: Template: home
 * Slug: ashiba-college/tpl-home
 * Categories: ashiba-college
 * Inserter: no
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"tagName":"main","className":"ac-main","layout":{"type":"default"}} -->
<main class="wp-block-group ac-main"><!-- wp:group {"className":"ac-pagehead ac-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-pagehead ac-pagehead--plain"><!-- wp:group {"className":"ac-in ac-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-pagehead__in"><!-- wp:heading {"level":1,"className":"ac-h1 ac-h1--page"} -->
<h1 class="wp-block-heading ac-h1 ac-h1--page"><?php echo wp_kses_post( ashiba_college_t( 'kdd1ba187' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-newsrows","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-newsrows"><!-- wp:group {"className":"ac-in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ac-list","layout":{"type":"default"}} -->
<div class="wp-block-query ac-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"ac-listrow","layout":{"type":"default"}} -->
<div class="wp-block-group ac-listrow"><!-- wp:post-date {"className":"ac-date"} /-->

<!-- wp:post-terms {"term":"category","className":"ac-row__chip"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"ac-h5"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( ashiba_college_t( 'k5be125ad' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->