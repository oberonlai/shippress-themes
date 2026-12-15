<?php
/**
 * Title: Template: home
 * Slug: kukan-studio/tpl-home
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Template: site-walk notes
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--paper kk-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--paper kk-sec--page"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--inner"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--inner"><?php echo esc_html( kukan_studio_t( 'tpl_notes_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-prose"} -->
<p class="kk-prose"><?php echo esc_html( kukan_studio_t( 'tpl_notes_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"kk-qrows"} -->
<div class="wp-block-query kk-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"kk-note-row","layout":{"type":"default"}} -->
<div class="wp-block-group kk-note-row"><!-- wp:post-date {"format":"Y-m-d","className":"kk-note-row__d"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"kk-note-row__t"} /--></div>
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
