<?php
/**
 * Title: Template: 404
 * Slug: iroha-identity/tpl-404
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Template body for 404
 */
?>
<!-- wp:group {"align":"full","className":"ii-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ii-pagehead"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'tpl_404_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ii-h1"} -->
<h1 class="wp-block-heading ii-h1"><?php echo esc_html( iroha_identity_t( 'tpl_404_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-sec--tight","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-sec--tight"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'tpl_404_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/work/' ); ?>"><?php echo esc_html( iroha_identity_t( 'tpl_404_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
