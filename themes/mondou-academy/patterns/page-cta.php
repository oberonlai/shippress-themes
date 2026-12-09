<?php
/**
 * Title: Page: reserve strip
 * Slug: mondou-academy/page-cta
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Closing violet field with the one reserve pill that ends every inner page.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-pagecta","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-pagecta"><!-- wp:group {"className":"mo-in mo-pagecta__in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-pagecta__in"><!-- wp:heading {"level":2,"fontSize":"banner","className":"mo-btitle mo-pagecta__h"} -->
<h2 class="wp-block-heading mo-btitle mo-pagecta__h has-banner-font-size"><?php echo esc_html( mondou_academy_t( 'page_cta_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-bstrap mo-pagecta__p"} -->
<p class="mo-bstrap mo-pagecta__p"><?php echo esc_html( mondou_academy_t( 'page_cta_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"mo-btns"} -->
<div class="wp-block-buttons mo-btns"><!-- wp:button {"className":"mo-pill mo-pill--white"} -->
<div class="wp-block-button mo-pill mo-pill--white"><a class="wp-block-button__link wp-element-button" href="/booking/"><?php echo esc_html( mondou_academy_t( 'cta_reserve' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
