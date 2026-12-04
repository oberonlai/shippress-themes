<?php
/**
 * Title: Template: single post
 * Slug: honshitsu-academy/tpl-single
 * Categories: honshitsu-academy
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Story template: a plain head with category and date, a 3:2 featured image and the story text.
 */
?>
<!-- wp:group {"tagName":"main","className":"ha-main","layout":{"type":"default"}} -->
<main class="wp-block-group ha-main"><!-- wp:group {"tagName":"section","align":"full","className":"ha-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-phead"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:group {"className":"ha-single__meta","layout":{"type":"default"}} -->
<div class="wp-block-group ha-single__meta"><!-- wp:post-terms {"term":"category","className":"ha-pcard__c"} /-->
<!-- wp:post-date {"className":"ha-pcard__d"} /--></div>
<!-- /wp:group --><!-- wp:post-title {"level":1,"className":"ha-h1 ha-h1--page"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ha-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-sec"><!-- wp:group {"className":"ha-wrap ha-wrap--840","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap ha-wrap--840"><!-- wp:post-featured-image {"aspectRatio":"3/2","className":"ha-single__img"} /-->
<!-- wp:post-content {"className":"ha-prose-block","layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","separator":" ","className":"ha-single__tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
