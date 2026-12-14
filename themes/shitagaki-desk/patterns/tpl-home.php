<?php
/**
 * Title: Template: journal
 * Slug: shitagaki-desk/tpl-home
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Journal listing with the stepped head.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-pagehead"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:html -->
<h1 class="sd-name sd-name--inner"><span class="sd-name__l1"><?php echo esc_html( shitagaki_desk_t( 'jr_n1' ) ); ?></span><span class="sd-name__l2"><?php echo esc_html( shitagaki_desk_t( 'jr_n2' ) ); ?></span></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"sd-lead sd-lead--page"} -->
<p class="sd-lead sd-lead--page"><?php echo esc_html( shitagaki_desk_t( 'jr_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-listing"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sd-qrows"} -->
<div class="wp-block-query sd-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"sd-prow","layout":{"type":"default"}} -->
<div class="wp-block-group sd-prow"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"sd-prow__img"} /--><!-- wp:group {"className":"sd-prow__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sd-prow__txt"><!-- wp:post-date {"format":"j M Y","className":"sd-date"} /--><!-- wp:post-title {"isLink":true,"level":2,"className":"sd-prow__t"} /--><!-- wp:post-excerpt {"excerptLength":26,"className":"sd-prow__x"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --><!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-about","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-about"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-open sd-open--off","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open sd-open--off"><!-- wp:group {"className":"sd-open__l","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__l"><!-- wp:paragraph {"className":"sd-label"} -->
<p class="sd-label"><?php echo esc_html( shitagaki_desk_t( 'lab_jr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sd-vt"} -->
<h2 class="wp-block-heading sd-vt"><?php echo esc_html( shitagaki_desk_t( 'jr_ttl' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-open__r","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__r"><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'jr_s1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'jr_s1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'jr_s2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'jr_s2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
