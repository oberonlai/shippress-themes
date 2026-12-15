<?php
/**
 * Title: Template: 404
 * Slug: naibu-forum/tpl-404
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Not found head and a button back to the notice feed.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-phead","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-phead"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:heading {"level":1,"fontSize":"display-l","className":"nf-h1 nf-h1--page"} -->
<h1 class="wp-block-heading nf-h1 nf-h1--page has-display-l-font-size"><?php echo esc_html( naibu_forum_t( 'nf_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-lead nf-lead--page"} -->
<p class="nf-lead nf-lead--page"><?php echo esc_html( naibu_forum_t( 'nf_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"nf-btns"} -->
<div class="wp-block-buttons nf-btns"><!-- wp:button {"className":"nf-btn"} -->
<div class="wp-block-button nf-btn"><a class="wp-block-button__link wp-element-button" href="/notices/"><?php echo esc_html( naibu_forum_t( 'nf_back' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
