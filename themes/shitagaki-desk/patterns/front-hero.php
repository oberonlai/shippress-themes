<?php
/**
 * Title: Home: framed photo strip, stepped name, info bar
 * Slug: shitagaki-desk/front-hero
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: First screen (strip / below-photo / info-bar): a framed horizontal strip of four drifting draft photographs, the stepped desk name and caption below it, and an info bar with the next review window.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"top","className":"sd-sec sd-hero","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull sd-sec sd-hero"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:html -->
<div class="sd-strip"><div class="sd-strip__frame"><p class="sd-strip__idx"><i aria-hidden="true"></i><?php echo esc_html( shitagaki_desk_t( 'hero_idx' ) ); ?></p><div class="sd-strip__win sp-marquee"><div class="sd-strip__set"><figure class="sd-strip__ph"><img src="<?php echo shitagaki_desk_img( 'strip-redline.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_strip-redline' ); ?>" width="1200" height="800" loading="eager" fetchpriority="high"/></figure><figure class="sd-strip__ph"><img src="<?php echo shitagaki_desk_img( 'strip-tracing.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_strip-tracing' ); ?>" width="1200" height="800" loading="eager"/></figure><figure class="sd-strip__ph"><img src="<?php echo shitagaki_desk_img( 'strip-model.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_strip-model' ); ?>" width="1200" height="800" loading="eager"/></figure><figure class="sd-strip__ph"><img src="<?php echo shitagaki_desk_img( 'strip-pinup.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_strip-pinup' ); ?>" width="1200" height="800" loading="eager"/></figure></div><div class="sd-strip__set" aria-hidden="true"><figure class="sd-strip__ph"><img src="<?php echo shitagaki_desk_img( 'strip-redline.webp' ); ?>" alt="" width="1200" height="800" loading="lazy"/></figure><figure class="sd-strip__ph"><img src="<?php echo shitagaki_desk_img( 'strip-tracing.webp' ); ?>" alt="" width="1200" height="800" loading="lazy"/></figure><figure class="sd-strip__ph"><img src="<?php echo shitagaki_desk_img( 'strip-model.webp' ); ?>" alt="" width="1200" height="800" loading="lazy"/></figure><figure class="sd-strip__ph"><img src="<?php echo shitagaki_desk_img( 'strip-pinup.webp' ); ?>" alt="" width="1200" height="800" loading="lazy"/></figure></div></div></div></div>
<!-- /wp:html --><!-- wp:group {"className":"sd-hero__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sd-hero__txt"><!-- wp:html -->
<h1 class="sd-name"><span class="sd-name__l1"><?php echo esc_html( shitagaki_desk_t( 'hero_name1' ) ); ?></span><span class="sd-name__l2"><?php echo esc_html( shitagaki_desk_t( 'hero_name2' ) ); ?></span></h1>
<!-- /wp:html --><!-- wp:group {"className":"sd-hero__side","layout":{"type":"default"}} -->
<div class="wp-block-group sd-hero__side"><!-- wp:html -->
<p class="sd-caps"><?php echo esc_html( shitagaki_desk_t( 'hero_cap1' ) ); ?><br><?php echo esc_html( shitagaki_desk_t( 'hero_cap2' ) ); ?><br><?php echo esc_html( shitagaki_desk_t( 'hero_cap3' ) ); ?><br><?php echo esc_html( shitagaki_desk_t( 'hero_cap4' ) ); ?></p>
<!-- /wp:html --><!-- wp:paragraph {"className":"sd-lead"} -->
<p class="sd-lead"><?php echo esc_html( shitagaki_desk_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-bar","layout":{"type":"default"}} -->
<div class="wp-block-group sd-bar"><!-- wp:html -->
<ul class="sd-bar__cells"><li class="sd-bar__c"><span class="sd-bar__k"><?php echo esc_html( shitagaki_desk_t( 'bar_k1' ) ); ?></span><span class="sd-bar__v"><?php echo esc_html( shitagaki_desk_t( 'bar_v1' ) ); ?></span></li><li class="sd-bar__c"><span class="sd-bar__k"><?php echo esc_html( shitagaki_desk_t( 'bar_k2' ) ); ?></span><span class="sd-bar__v"><?php echo esc_html( shitagaki_desk_t( 'bar_v2' ) ); ?></span></li><li class="sd-bar__c"><span class="sd-bar__k"><?php echo esc_html( shitagaki_desk_t( 'bar_k3' ) ); ?></span><span class="sd-bar__v"><?php echo esc_html( shitagaki_desk_t( 'bar_v3' ) ); ?></span></li></ul>
<!-- /wp:html --><!-- wp:group {"className":"sd-bar__cta","layout":{"type":"default"}} -->
<div class="wp-block-group sd-bar__cta"><!-- wp:buttons {"className":"sd-btns"} -->
<div class="wp-block-buttons sd-btns"><!-- wp:button {"className":"sd-cta"} -->
<div class="wp-block-button sd-cta"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( shitagaki_desk_t( 'cta_review' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
