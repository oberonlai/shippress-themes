<?php
/**
 * Title: Home: three-pane product hero with title panel and logo row
 * Slug: hama-marine/front-hero
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Description: Flush 60/40 three-pane photo grid, a solid teal title panel across the seam, a docked logo row.
 */
?>
<!-- wp:group {"className":"hm-hero","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-hero"><!-- wp:group {"className":"hm-hero__a","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__a"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-hero__p1"} -->
<figure class="wp-block-image size-full hm-hero__p1"><img src="<?php echo hama_marine_img( 'p01-bench.webp' ); ?>" alt="<?php echo hama_marine_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-hero__p2"} -->
<figure class="wp-block-image size-full hm-hero__p2"><img src="<?php echo hama_marine_img( 'p02-bench2.webp' ); ?>" alt="<?php echo hama_marine_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-hero__b sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__b sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-hero__p3"} -->
<figure class="wp-block-image size-full hm-hero__p3"><img src="<?php echo hama_marine_img( 'p03-chart.webp' ); ?>" alt="<?php echo hama_marine_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-hero__c","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__c"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-hero__p4"} -->
<figure class="wp-block-image size-full hm-hero__p4"><img src="<?php echo hama_marine_img( 'p04-counter.webp' ); ?>" alt="<?php echo hama_marine_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group hm-hero__panel"><!-- wp:paragraph {"className":"hm-hero__tag"} -->
<p class="hm-hero__tag"><?php echo esc_html( hama_marine_t( 'hero_tagline' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"hm-hero__h1"} -->
<h1 class="wp-block-heading hm-hero__h1"><?php echo esc_html( hama_marine_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:html -->
<span class="hm-pager" aria-hidden="true"><span class="hm-pager__dots"><i class="hm-pager__d1"></i><i class="hm-pager__d2"></i></span><span class="hm-pager__line"></span></span>
<!-- /wp:html --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-logorow","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hm-logorow"><!-- wp:heading {"level":2,"className":"screen-reader-text"} -->
<h2 class="wp-block-heading screen-reader-text"><?php echo esc_html( hama_marine_t( 'makers_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"hm-logorow__in","layout":{"type":"default"}} -->
<div class="wp-block-group hm-logorow__in"><!-- wp:html -->
<a class="hm-cell hm-cell--teal" href="<?php echo hama_marine_url( '/yard-accounts/' ); ?>"><svg class="hm-ico" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 3h11a2 2 0 0 1 2 2v13H7a2 2 0 0 1-2-2V3zM5 16a2 2 0 0 1 2-2h11M9 7h6M9 10h4"/></svg><span><?php echo esc_html( hama_marine_t( 'bar_account' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:html -->
<a class="hm-cell hm-cell--graphite" href="<?php echo hama_marine_url( '/visit/' ); ?>"><svg class="hm-ico" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 21s-6-5.6-6-10.5a6 6 0 0 1 12 0C18 15.4 12 21 12 21zM12 8.5a2.2 2.2 0 1 0 0 4.4 2.2 2.2 0 0 0 0-4.4z"/></svg><span><?php echo esc_html( hama_marine_t( 'bar_visit' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"hm-cell hm-wm hm-wm--k1"} -->
<p class="hm-cell hm-wm hm-wm--k1"><?php echo esc_html( hama_marine_t( 'wm_k1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-cell hm-wm hm-wm--k2"} -->
<p class="hm-cell hm-wm hm-wm--k2"><?php echo esc_html( hama_marine_t( 'wm_k2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-cell hm-wm hm-wm--k3"} -->
<p class="hm-cell hm-wm hm-wm--k3"><?php echo esc_html( hama_marine_t( 'wm_k3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-cell hm-wm hm-wm--k4"} -->
<p class="hm-cell hm-wm hm-wm--k4"><?php echo esc_html( hama_marine_t( 'wm_k4' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-cell hm-wm hm-wm--k5"} -->
<p class="hm-cell hm-wm hm-wm--k5"><?php echo esc_html( hama_marine_t( 'wm_k5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
