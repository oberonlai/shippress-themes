<?php
/**
 * Title: Template: archive
 * Slug: mihari-photograph/tpl-archive
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: Journal list: title on a hairline, dated rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mp-sec mp-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mp-sec mp-pagehead"><!-- wp:group {"className":"mp-in","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in"><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"className":"mp-h1 mp-h1--page"} /--><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"mp-loop"} -->
<div class="wp-block-query mp-loop"><!-- wp:post-template {"className":"mp-loop__list"} -->
<!-- wp:group {"className":"mp-loop__item","layout":{"type":"default"}} -->
<div class="wp-block-group mp-loop__item"><!-- wp:post-date {"className":"mp-loop__date"} /-->
<!-- wp:post-title {"level":2,"isLink":true,"className":"mp-loop__t"} /-->
<!-- wp:post-excerpt {"className":"mp-loop__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"mp-pager"} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"mp-note"} -->
<p class="mp-note"><?php echo esc_html( mihari_photograph_t( 'tpl_no_results' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
