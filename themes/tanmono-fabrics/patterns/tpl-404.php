<?php
/**
 * Title: Page not found
 * Slug: tanmono-fabrics/tpl-404
 * Categories: tanmono-fabrics
 * Inserter: no
 * Viewport Width: 1440
 * Description: The 404 page: a short line and a way back home.
 */
?>
<!-- wp:group {"tagName":"section","className":"tf-sec tf-inner","layout":{"type":"default"}} -->
<section class="wp-block-group tf-sec tf-inner"><!-- wp:group {"className":"tf-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap"><!-- wp:heading {"level":1,"className":"tf-h1 tf-h1--inner"} -->
<h1 class="wp-block-heading tf-h1 tf-h1--inner"><?php echo esc_html( tanmono_fabrics_t( 'nf_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'nf_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"tf-more"} -->
<p class="tf-more"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'nf_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
