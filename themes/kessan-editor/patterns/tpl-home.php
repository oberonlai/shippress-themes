<?php
/**
 * Title: Template: home
 * Slug: kessan-editor/tpl-home
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: Template: site-walk notes
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ke-sec ke-sec--paper ke-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ke-sec ke-sec--paper ke-sec--page"><!-- wp:group {"className":"ke-in","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in"><!-- wp:heading {"level":1,"className":"ke-h1 ke-h1--inner"} -->
<h1 class="wp-block-heading ke-h1 ke-h1--inner"><?php echo esc_html( kessan_editor_t( 'tpl_notes_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-prose"} -->
<p class="ke-prose"><?php echo esc_html( kessan_editor_t( 'tpl_notes_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ke-qrows"} -->
<div class="wp-block-query ke-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"ke-note-row","layout":{"type":"default"}} -->
<div class="wp-block-group ke-note-row"><!-- wp:post-date {"format":"Y-m-d","className":"ke-note-row__d"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"ke-note-row__t"} /--></div>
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
