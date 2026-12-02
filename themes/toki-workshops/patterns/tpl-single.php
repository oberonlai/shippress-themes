<?php
/**
 * Title: Template: tpl-single
 * Slug: toki-workshops/tpl-single
 * Categories: toki-workshops
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Single post: category word, title, date, framed photo, text column and related posts as rows.
 */
?>
<!-- wp:group {"tagName":"main","className":"tk-main","layout":{"type":"default"}} -->
<main class="wp-block-group tk-main"><!-- wp:group {"className":"tk-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead"><!-- wp:group {"className":"tk-wide tk-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-phead__in"><!-- wp:post-terms {"term":"category","className":"tk-word tk-word--post"} /-->

<!-- wp:post-title {"level":1,"className":"tk-h1 tk-h1--page"} /-->

<!-- wp:post-date {"className":"tk-date"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-prose","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-sec tk-prose"><!-- wp:group {"className":"tk-in tk-prose__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-prose__in"><!-- wp:post-featured-image {"aspectRatio":"2.36","className":"tk-post__img"} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:post-terms {"term":"post_tag","className":"tk-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page tk-sec--cream","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-sec tk-sec--page tk-sec--cream"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Related"><span class="sp-reveal sp-reveal--up" aria-hidden="true">R</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">l</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">a</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">t</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">d</span></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 't_related' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"tk-list tk-list--related","layout":{"type":"default"}} -->
<div class="wp-block-query tk-list tk-list--related"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"tk-row tk-row--post","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--post"><!-- wp:post-date {"className":"tk-row__d"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"tk-row__h"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
