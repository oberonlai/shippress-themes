<?php
/**
 * Title: Front: dashed notes ledger
 * Slug: tsuzuri-partners/front-notes
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: The three newest notes as a dashed ledger with a View all circle arrow.
 */
?>
<!-- wp:group {"anchor":"notes","tagName":"section","align":"full","className":"tp-sec tp-notes","layout":{"type":"default"}} -->
<section id="notes" class="wp-block-group alignfull tp-sec tp-notes"><!-- wp:group {"className":"tp-in tp-notes__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-notes__grid"><!-- wp:group {"className":"tp-notes__l","layout":{"type":"default"}} -->
<div class="wp-block-group tp-notes__l"><!-- wp:heading {"level":2,"fontSize":"xx-large","className":"tp-word"} -->
<h2 class="wp-block-heading tp-word has-xx-large-font-size"><?php echo esc_html( tp_t( 'notes_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<span class="tp-ticks" aria-hidden="true"></span>
<!-- /wp:html --><!-- wp:paragraph {"className":"tp-link tp-link--ring"} -->
<p class="tp-link tp-link--ring"><a href="/notes/"><?php echo esc_html( tp_t( 'notes_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sp-reveal sp-reveal--up tp-notes__r","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up tp-notes__r"><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"tp-ledger-q"} -->
<div class="wp-block-query tp-ledger-q"><!-- wp:post-template -->
<!-- wp:group {"className":"tp-notes__row","layout":{"type":"default"}} -->
<div class="wp-block-group tp-notes__row"><!-- wp:post-date {"format":"Y/m/d","className":"tp-notes__date"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"tp-notes__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
