<?php
/**
 * Title: Template: archive-product
 * Slug: hama-marine/tpl-archive-product
 * Categories: hama-marine
 * Inserter: no
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"tagName":"main","className":"hm-main","layout":{"type":"default"}} -->
<main class="wp-block-group hm-main"><!-- wp:group {"className":"hm-pagehead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-pagehead"><!-- wp:group {"className":"hm-in","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in"><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1,"className":"hm-h1 hm-h1--page"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"hm-sec hm-sec--s hm-sec--first","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s hm-sec--first"><!-- wp:group {"className":"hm-in hm-in--wide","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-in--wide"><!-- wp:pattern {"slug":"hama-marine/tpl-shop-head"} /-->

<!-- wp:woocommerce/store-notices /-->

<!-- wp:group {"className":"hm-shopbar","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group hm-shopbar"><!-- wp:woocommerce/product-results-count /-->

<!-- wp:woocommerce/catalog-sorting /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":12,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":true,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"hm-products"} -->
<div class="wp-block-woocommerce-product-collection hm-products"><!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"single","isDescendentOfQueryLoop":true,"aspectRatio":"1","className":"hm-product__image"} /-->

<!-- wp:group {"className":"hm-product__plate","layout":{"type":"default"}} -->
<div class="wp-block-group hm-product__plate"><!-- wp:post-title {"level":3,"isLink":true,"className":"hm-product__title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"className":"hm-product__price"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo wp_kses_post( hama_marine_t( 'ke31b0250' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->