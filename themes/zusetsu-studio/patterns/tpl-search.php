<?php
/**
 * Title: Template: search results
 * Slug: zusetsu-studio/tpl-search
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Search results with the plate-strip head.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--strip","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--strip"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:html -->
<div class="zs-grid zs-grid--strip"><figure class="zs-cell zs-cell--big"><img src="<?php echo zusetsu_studio_img( 'h2.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h2' ); ?>" width="1248" height="832" loading="eager" fetchpriority="high"/><span class="zs-tag"><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'tag_h2' ) ); ?></span></figure><figure class="zs-cell zs-cell--s1"><img src="<?php echo zusetsu_studio_img( 'h3.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h3' ); ?>" width="1248" height="832" loading="eager"/></figure><figure class="zs-cell zs-cell--s2"><img src="<?php echo zusetsu_studio_img( 'h4.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h4' ); ?>" width="1248" height="832" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"zs-strip__body","layout":{"type":"default"}} -->
<div class="wp-block-group zs-strip__body"><!-- wp:html -->
<ul class="zs-chips"><li><?php echo esc_html( zusetsu_studio_t( 'chip_search_1' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_search_2' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_search_3' ) ); ?></li></ul>
<!-- /wp:html --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"zs-h1 zs-h1--inner"} -->
<h1 class="wp-block-heading zs-h1 zs-h1--inner has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'tpl_search_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-sub","fontSize":"lead"} -->
<p class="zs-sub has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'tpl_search_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-listing"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"zs-qrows"} -->
<div class="wp-block-query zs-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"zs-row zs-row--thumb","layout":{"type":"default"}} -->
<div class="wp-block-group zs-row zs-row--thumb"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"zs-row__img"} /--><!-- wp:group {"className":"zs-row__txt","layout":{"type":"default"}} -->
<div class="wp-block-group zs-row__txt"><!-- wp:post-date {"format":"j M Y","className":"zs-date"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"zs-row__t"} /-->
<!-- wp:post-excerpt {"excerptLength":26,"className":"zs-row__x"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
