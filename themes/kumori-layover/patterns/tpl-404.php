<?php
/**
 * Title: Not found
 * Slug: kumori-layover/tpl-404
 * Categories: kumori-layover
 * Inserter: no
 * Viewport Width: 1440
 * Description: The 404 page: a short line and a way back to the rooms and the block desk.
 */
?>
<!-- wp:group {"tagName":"section","className":"kl-sec kl-inner","layout":{"type":"default"}} -->
<section class="wp-block-group kl-sec kl-inner"><!-- wp:group {"className":"kl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group kl-wrap"><!-- wp:heading {"level":1,"className":"kl-h1 kl-h1--inner"} -->
<h1 class="wp-block-heading kl-h1 kl-h1--inner"><?php echo esc_html( kumori_layover_t( 'nf_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-body"} -->
<p class="kl-body"><?php echo esc_html( kumori_layover_t( 'nf_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-more"} -->
<p class="kl-more"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'nf_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
