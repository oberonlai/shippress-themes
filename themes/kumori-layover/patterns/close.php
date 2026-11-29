<?php
/**
 * Title: Close: request a layover block
 * Slug: kumori-layover/close
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: A slate band with the closing line, three ruled facts and the navy request cell.
 */
?>
<!-- wp:group {"anchor":"request","tagName":"section","className":"kl-sec kl-close kl-dark","layout":{"type":"default"}} -->
<section id="request" class="wp-block-group kl-sec kl-close kl-dark"><!-- wp:group {"className":"kl-close__in","layout":{"type":"default"}} -->
<div class="wp-block-group kl-close__in"><!-- wp:group {"className":"kl-close__copy","layout":{"type":"default"}} -->
<div class="wp-block-group kl-close__copy"><!-- wp:heading {"level":2,"className":"kl-h2 kl-h2--light"} -->
<h2 class="wp-block-heading kl-h2 kl-h2--light"><?php echo esc_html( kumori_layover_t( 'cls_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-close__p"} -->
<p class="kl-close__p"><?php echo esc_html( kumori_layover_t( 'cls_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-close__facts","layout":{"type":"default"}} -->
<div class="wp-block-group kl-close__facts"><!-- wp:html -->
<ul class="kl-facts"><li><?php echo esc_html( kumori_layover_t( 'cls_f1' ) ); ?></li><li><a href="mailto:blocks@kumori-layover.example">blocks@kumori-layover.example</a></li><li><?php echo esc_html( kumori_layover_t( 'cls_f3' ) ); ?></li></ul>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"kl-cell-btn"} -->
<p class="kl-cell-btn"><a href="<?php echo esc_url( home_url( '/book-a-block/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'cls_cta' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
