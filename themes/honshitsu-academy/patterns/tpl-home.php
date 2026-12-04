<?php
/**
 * Title: Template: Stories list
 * Slug: honshitsu-academy/tpl-home
 * Categories: honshitsu-academy
 * Keywords: posts
 * Viewport Width: 1440
 * Inserter: no
 * Description: The posts page: a plain head and a three-column list of story cards.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ha-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-phead"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:heading {"level":1,"className":"ha-h1 ha-h1--page"} -->
<h1 class="wp-block-heading ha-h1 ha-h1--page"><?php echo esc_html( honshitsu_academy_t( 'tp_stories_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-phead__lede"} -->
<p class="ha-phead__lede"><?php echo esc_html( honshitsu_academy_t( 'tp_stories_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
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
<!-- /wp:group -->
