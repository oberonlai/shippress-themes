<?php
/**
 * Title: Template: studio notes
 * Slug: hatsugen-studio/tpl-home
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Template: studio notes.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-sec hs-sec--paper hs-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-sec hs-sec--paper hs-sec--page"><!-- wp:group {"className":"hs-in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in"><!-- wp:heading {"level":1,"className":"hs-h1 hs-h1--inner"} -->
<h1 class="wp-block-heading hs-h1 hs-h1--inner"><?php echo esc_html( hatsugen_studio_t( 'tpl_notes_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-notes-intro"} -->
<p class="hs-notes-intro"><?php echo esc_html( hatsugen_studio_t( 'tpl_notes_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"hs-qrows"} -->
<div class="wp-block-query hs-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"hs-note-row","layout":{"type":"default"}} -->
<div class="wp-block-group hs-note-row"><!-- wp:post-date {"format":"Y-m-d","className":"hs-note-row__d"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"hs-note-row__t"} /--></div>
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

