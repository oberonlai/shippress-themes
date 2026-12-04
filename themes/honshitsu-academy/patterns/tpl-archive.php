<?php
/**
 * Title: Template: archive, category, tag, search
 * Slug: honshitsu-academy/tpl-archive
 * Categories: honshitsu-academy
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Archive title and a three-column list of post cards.
 */
?>
<!-- wp:group {"tagName":"main","className":"ha-main","layout":{"type":"default"}} -->
<main class="wp-block-group ha-main"><!-- wp:group {"tagName":"section","align":"full","className":"ha-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-phead"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:query-title {"level":1,"className":"ha-h1 ha-h1--page"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ha-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-sec"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ha-posts","layout":{"type":"default"}} -->
<div class="wp-block-query ha-posts"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"ha-pcard","layout":{"type":"default"}} -->
<div class="wp-block-group ha-pcard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"ha-pcard__img"} /-->

<!-- wp:post-terms {"term":"category","className":"ha-pcard__c"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"ha-pcard__t"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"ha-pcard__x"} /-->

<!-- wp:post-date {"className":"ha-pcard__d"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( honshitsu_academy_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
