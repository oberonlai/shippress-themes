<?php
/**
 * Title: Template: shop head
 * Slug: hama-marine/tpl-shop-head
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Inserter: no
 * Description: Template: shop head
 */
?>
<!-- wp:paragraph {"className":"hm-intro"} -->
<p class="hm-intro"><?php echo esc_html( hama_marine_t( 'shop_intro' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"hm-shopnav","layout":{"type":"default"}} -->
<div class="wp-block-group hm-shopnav"><!-- wp:paragraph {"className":"hm-shopnav__a"} -->
<p class="hm-shopnav__a"><a href="<?php echo hama_marine_url( '/shop/' ); ?>"><?php echo esc_html( hama_marine_t( 'shop_cat_all' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-shopnav__a"} -->
<p class="hm-shopnav__a"><a href="<?php echo hama_marine_url( '/product-category/rope-line/' ); ?>"><?php echo esc_html( hama_marine_t( 'shop_cat_0' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-shopnav__a"} -->
<p class="hm-shopnav__a"><a href="<?php echo hama_marine_url( '/product-category/coatings/' ); ?>"><?php echo esc_html( hama_marine_t( 'shop_cat_1' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-shopnav__a"} -->
<p class="hm-shopnav__a"><a href="<?php echo hama_marine_url( '/product-category/hardware/' ); ?>"><?php echo esc_html( hama_marine_t( 'shop_cat_2' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
