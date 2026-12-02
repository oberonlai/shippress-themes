<?php
/**
 * Title: Front: start a brief band
 * Slug: iroha-identity/front-brief
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Home closing ink band: Start with the words, address, hours and the start a brief chip
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-brief","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-brief"><!-- wp:group {"className":"ii-wrap ii-split","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap ii-split"><!-- wp:group {"className":"ii-brief__text","layout":{"type":"default"}} -->
<div class="wp-block-group ii-brief__text"><!-- wp:heading {"level":2,"className":"ii-h1 ii-h1--light"} -->
<h2 class="wp-block-heading ii-h1 ii-h1--light"><?php echo esc_html( iroha_identity_t( 'brief_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ii-brief__p"} -->
<p class="ii-brief__p"><?php echo esc_html( iroha_identity_t( 'brief_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-brief__side","layout":{"type":"default"}} -->
<div class="wp-block-group ii-brief__side"><!-- wp:paragraph {"className":"ii-brief__addr"} -->
<p class="ii-brief__addr"><?php echo esc_html( iroha_identity_t( 'brief_addr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-brief__addr"} -->
<p class="ii-brief__addr"><?php echo esc_html( iroha_identity_t( 'brief_hours' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-brief__addr"} -->
<p class="ii-brief__addr"><a href="mailto:hello@iroha-identity.example">hello@iroha-identity.example</a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip ii-chip--light"} -->
<div class="wp-block-button ii-chip ii-chip--light"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/start-a-brief/' ); ?>"><?php echo esc_html( iroha_identity_t( 'brief_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
