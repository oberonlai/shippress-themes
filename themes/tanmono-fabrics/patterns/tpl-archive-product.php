<?php
/**
 * Title: Template: archive-product
 * Slug: tanmono-fabrics/tpl-archive-product
 * Categories: tanmono-fabrics
 * Inserter: no
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"tagName":"main","className":"tf-main","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group tf-main" style="margin-top:0"><!-- wp:group {"tagName":"section","align":"full","className":"tf-section tf-section--opening tf-page-head tf-shop-head","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull tf-section tf-section--opening tf-page-head tf-shop-head"><!-- wp:woocommerce/breadcrumbs {"align":"wide","className":"tf-crumbs"} /-->

<!-- wp:group {"align":"wide","className":"tf-opening","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide tf-opening"><!-- wp:group {"className":"tf-opening__title","layout":{"type":"default"}} -->
<div class="wp-block-group tf-opening__title"><!-- wp:query-title {"type":"archive","showPrefix":false} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-opening__side","layout":{"type":"default"}} -->
<div class="wp-block-group tf-opening__side"><!-- wp:term-description {"className":"is-style-lead"} /-->

<!-- wp:woocommerce/product-categories {"hasCount":false,"hasEmpty":false,"isHierarchical":false,"className":"tf-shop-chips"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"tf-section tf-section--flush-top","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull tf-section tf-section--flush-top"><!-- wp:woocommerce/store-notices {"align":"wide"} /-->

<!-- wp:group {"align":"wide","className":"tf-shop-bar","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide tf-shop-bar"><!-- wp:woocommerce/product-results-count /-->

<!-- wp:woocommerce/catalog-sorting /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"woocommerceAttributes":[],"woocommerceStockStatus":["instock","outofstock","onbackorder"],"taxQuery":{},"isProductCollectionBlock":true,"perPage":12,"pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":true},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"convertedFromProducts":false,"queryContextIncludes":["collection"],"align":"wide","className":"tf-products"} -->
<div class="wp-block-woocommerce-product-collection alignwide tf-products"><!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"aspectRatio":"1/1","className":"tf-product__image"} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:post-terms {"term":"product_cat","className":"tf-product__cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"tf-product__title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true,"className":"tf-product__price"} /-->

<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true,"className":"tf-product__button"} /-->
<!-- /wp:woocommerce/product-template -->

<!-- wp:query-pagination {"className":"tf-pagination","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr( tanmono_fabrics_t( 'add1f775e' ) ); ?>"} /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next {"label":"<?php echo esc_attr( tanmono_fabrics_t( 'a10ac3d04' ) ); ?>"} /-->
<!-- /wp:query-pagination -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( tanmono_fabrics_t( 'k60b40788' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->