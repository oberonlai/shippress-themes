<?php
/**
 * Title: Template: single notice
 * Slug: naibu-forum/tpl-single
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Notice header with dot-pill category, 16:9 framed image and 68ch body.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-phead nf-phead--s","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-phead nf-phead--s"><!-- wp:group {"className":"nf-in nf-single__h","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in nf-single__h"><!-- wp:post-terms {"term":"category","className":"nf-pill"} /--><!-- wp:post-title {"level":1,"fontSize":"display-l","className":"nf-h1 nf-h1--page"} /--><!-- wp:post-date {"format":"l j F Y","className":"nf-row__d"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--paper","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--paper"><!-- wp:group {"className":"nf-in nf-single","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in nf-single"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"nf-single__img"} /--><!-- wp:post-content {"layout":{"type":"constrained","contentSize":"68ch"}} /--><!-- wp:post-terms {"term":"post_tag","prefix":"Tags: ","className":"nf-single__tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
