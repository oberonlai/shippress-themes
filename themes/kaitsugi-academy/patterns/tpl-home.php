<?php
/**
 * Title: Template: home (notes)
 * Slug: kaitsugi-academy/tpl-home
 * Categories: kaitsugi-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Template: notes list
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-sec--white ka-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-sec--white ka-sec--page"><!-- wp:group {"className":"ka-in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-in"><!-- wp:heading {"level":1,"className":"ka-h1 ka-h1--inner"} -->
<h1 class="wp-block-heading ka-h1 ka-h1--inner"><?php echo esc_html( kaitsugi_academy_t( 'tpl_notes_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ka-prose"} -->
<p class="ka-prose"><?php echo esc_html( kaitsugi_academy_t( 'tpl_notes_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ka-qrows"} -->
<div class="wp-block-query ka-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"ka-note-row","layout":{"type":"default"}} -->
<div class="wp-block-group ka-note-row"><!-- wp:post-date {"format":"Y-m-d","className":"ka-note-row__d"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"ka-note-row__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
