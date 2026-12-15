<?php
/**
 * Title: Template: single
 * Slug: mihari-photograph/tpl-single
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: Case story or field note: date and category on a hairline, title, content and its tags.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mp-sec mp-pagehead mp-pagehead--inner mp-inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mp-sec mp-pagehead mp-pagehead--inner mp-inner"><!-- wp:group {"className":"mp-in","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in"><!-- wp:post-title {"level":1,"className":"mp-h1 mp-h1--page"} /-->
<!-- wp:group {"className":"mp-in mp-line mp-line--head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-line mp-line--head"><!-- wp:post-date {"className":"mp-line__label"} /--><!-- wp:group {"className":"mp-rule mp-rule--head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-rule mp-rule--head"><!-- wp:post-terms {"term":"category","className":"mp-loop__cat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:post-featured-image {"className":"mp-fig mp-fig--wide"} /-->
<!-- wp:post-content {"className":"mp-article","layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"mp-single__tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
