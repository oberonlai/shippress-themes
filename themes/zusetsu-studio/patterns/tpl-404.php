<?php
/**
 * Title: Template: not found
 * Slug: zusetsu-studio/tpl-404
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: 404 page with the plate-strip head and a way back.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--strip","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--strip"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:html -->
<div class="zs-grid zs-grid--strip"><figure class="zs-cell zs-cell--big"><img src="<?php echo zusetsu_studio_img( 'h2.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h2' ); ?>" width="1248" height="832" loading="eager" fetchpriority="high"/><span class="zs-tag"><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'tag_h2' ) ); ?></span></figure><figure class="zs-cell zs-cell--s1"><img src="<?php echo zusetsu_studio_img( 'h3.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h3' ); ?>" width="1248" height="832" loading="eager"/></figure><figure class="zs-cell zs-cell--s2"><img src="<?php echo zusetsu_studio_img( 'h4.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h4' ); ?>" width="1248" height="832" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"zs-strip__body","layout":{"type":"default"}} -->
<div class="wp-block-group zs-strip__body"><!-- wp:html -->
<ul class="zs-chips"><li><?php echo esc_html( zusetsu_studio_t( 'chip_e404_1' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_e404_2' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_e404_3' ) ); ?></li></ul>
<!-- /wp:html --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"zs-h1 zs-h1--inner"} -->
<h1 class="wp-block-heading zs-h1 zs-h1--inner has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'tpl_404_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-sub","fontSize":"lead"} -->
<p class="zs-sub has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'tpl_404_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:buttons {"className":"zs-btns"} -->
<div class="wp-block-buttons zs-btns"><!-- wp:button {"className":"zs-btn zs-btn--cobalt zs-btn--arrow"} -->
<div class="wp-block-button zs-btn zs-btn--cobalt zs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="/"><?php echo esc_html( zusetsu_studio_t( 'tpl_404_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
