<?php
/**
 * Title: Template: not found
 * Slug: nedan-partners/tpl-404
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Inserter: no
 * Description: Slate title bar and a button home.
 */
?>
<!-- wp:group {"className":"np-bar","layout":{"type":"default"}} -->
<div class="wp-block-group np-bar"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'tx_404' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"np-h1 np-h1--in"} -->
<h1 class="wp-block-heading np-h1 np-h1--in"><?php echo esc_html( nedan_partners_t( 'tx_404_h' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-wrap np-in","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-in"><!-- wp:paragraph {"className":"np-p"} -->
<p class="np-p"><?php echo esc_html( nedan_partners_t( 'tx_404_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"np-btns"} -->
<div class="wp-block-buttons np-btns"><!-- wp:button {"className":"np-btn"} -->
<div class="wp-block-button np-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo nedan_partners_url( '/' ); ?>"><?php echo esc_html( nedan_partners_t( 'tx_home' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
