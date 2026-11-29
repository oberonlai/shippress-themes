<?php
/**
 * Title: Header: two tiers, reserve cell, pipe menu
 * Slug: kumori-layover/header-main
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: Sticky white header in two tiers: wordmark, utility row and a solid Book a block cell on top, the single hairline-piped menu below, and a 1 px navy rule.
 */
?>
<!-- wp:group {"className":"kl-head","layout":{"type":"default"}} -->
<div class="wp-block-group kl-head"><!-- wp:group {"className":"kl-head__top","layout":{"type":"default"}} -->
<div class="wp-block-group kl-head__top"><!-- wp:html -->
<a class="kl-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="kl-logo__a"><?php echo esc_html( kumori_layover_t( 'logo_a' ) ); ?></span><span class="kl-logo__b"><?php echo esc_html( kumori_layover_t( 'logo_b' ) ); ?></span></a>
<!-- /wp:html -->

<!-- wp:html -->
<ul class="kl-util"><li><?php echo kumori_layover_icon( 'caret', 'kl-caret' ); ?><span><?php echo esc_html( kumori_layover_t( 'util_desk' ) ); ?></span></li><li><?php echo kumori_layover_icon( 'caret', 'kl-caret' ); ?><a href="<?php echo esc_url( home_url( '/facilities/#shuttle' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'util_shuttle' ) ); ?></a></li><li><?php echo kumori_layover_icon( 'caret', 'kl-caret' ); ?><a href="<?php echo esc_url( home_url( '/crew-rates/#terms' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'util_terms' ) ); ?></a></li></ul>
<!-- /wp:html -->

<!-- wp:html -->
<a class="kl-reserve" href="<?php echo esc_url( home_url( '/book-a-block/' ) ); ?>"><span class="kl-reserve__a"><?php echo esc_html( kumori_layover_t( 'reserve_a' ) ); ?></span><span class="kl-reserve__b"><?php echo esc_html( kumori_layover_t( 'reserve_b' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"always","className":"kl-nav","layout":{"type":"flex","justifyContent":"center"}} /--></div>
<!-- /wp:group -->
