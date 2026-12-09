<?php
/**
 * Title: Page: services
 * Slug: zusetsu-studio/page-services
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: The four services as a card mosaic with a photograph, prices and a row of full descriptions.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--strip","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--strip"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:html -->
<div class="zs-grid zs-grid--strip"><figure class="zs-cell zs-cell--big"><img src="<?php echo zusetsu_studio_img( 't1.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_t1' ); ?>" width="1280" height="720" loading="eager" fetchpriority="high"/><span class="zs-tag"><i aria-hidden="true"></i><?php echo esc_html( zusetsu_studio_t( 'stag_t1' ) ); ?></span></figure><figure class="zs-cell zs-cell--s1"><img src="<?php echo zusetsu_studio_img( 'h2.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h2' ); ?>" width="1248" height="832" loading="eager"/></figure><figure class="zs-cell zs-cell--s2"><img src="<?php echo zusetsu_studio_img( 'h3.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_h3' ); ?>" width="1248" height="832" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"zs-strip__body","layout":{"type":"default"}} -->
<div class="wp-block-group zs-strip__body"><!-- wp:html -->
<ul class="zs-chips"><li><?php echo esc_html( zusetsu_studio_t( 'chip_services_1' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_services_2' ) ); ?></li><li><?php echo esc_html( zusetsu_studio_t( 'chip_services_3' ) ); ?></li></ul>
<!-- /wp:html --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"zs-h1 zs-h1--inner"} -->
<h1 class="wp-block-heading zs-h1 zs-h1--inner has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'services_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-sub","fontSize":"lead"} -->
<p class="zs-sub has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'services_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--svcpage","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--svcpage"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:group {"className":"zs-mosaic zs-mosaic--page","layout":{"type":"default"}} -->
<div class="wp-block-group zs-mosaic zs-mosaic--page"><!-- wp:html -->
<figure class="zs-svc zs-svc--big zs-svc--photo"><img src="<?php echo zusetsu_studio_img( 'w2.webp' ); ?>" alt="<?php echo zusetsu_studio_a( 'alt_w2' ); ?>" width="1152" height="864" loading="lazy"/></figure>
<!-- /wp:html --><!-- wp:group {"className":"zs-mosaic__r sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group zs-mosaic__r sp-stagger"><!-- wp:group {"className":"zs-svc sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-svc sp-reveal sp-reveal--up"><!-- wp:html -->
<svg class="zs-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="10" cy="10" r="6"/><path d="m15 15 6 6"/></svg>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"zs-h3 zs-h3--sm"} -->
<h3 class="wp-block-heading zs-h3 zs-h3--sm"><?php echo esc_html( zusetsu_studio_t( 'svc_t1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body"} -->
<p class="zs-body"><?php echo esc_html( zusetsu_studio_t( 'svc_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-svc__price"} -->
<p class="zs-svc__price"><?php echo esc_html( zusetsu_studio_t( 'svc_pr1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-svc__go"} -->
<p class="zs-svc__go"><a href="/journal-figures/"><?php echo esc_html( zusetsu_studio_t( 'svc_go1' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-svc sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-svc sp-reveal sp-reveal--up"><!-- wp:html -->
<svg class="zs-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 19C5 10 10 5 20 4c0 9-5 14-15 15z"/><path d="M5 19 15 9"/></svg>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"zs-h3 zs-h3--sm"} -->
<h3 class="wp-block-heading zs-h3 zs-h3--sm"><?php echo esc_html( zusetsu_studio_t( 'svc_t2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body"} -->
<p class="zs-body"><?php echo esc_html( zusetsu_studio_t( 'svc_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-svc__price"} -->
<p class="zs-svc__price"><?php echo esc_html( zusetsu_studio_t( 'svc_pr2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-svc__go"} -->
<p class="zs-svc__go"><a href="/textbook-plates/"><?php echo esc_html( zusetsu_studio_t( 'svc_go2' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-svc sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-svc sp-reveal sp-reveal--up"><!-- wp:html -->
<svg class="zs-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="8" width="20" height="8" rx="1"/><rect x="8" y="10" width="6" height="4"/></svg>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"zs-h3 zs-h3--sm"} -->
<h3 class="wp-block-heading zs-h3 zs-h3--sm"><?php echo esc_html( zusetsu_studio_t( 'svc_t3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body"} -->
<p class="zs-body"><?php echo esc_html( zusetsu_studio_t( 'svc_p3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-svc__price"} -->
<p class="zs-svc__price"><?php echo esc_html( zusetsu_studio_t( 'svc_pr3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-svc__go"} -->
<p class="zs-svc__go"><a href="/museum-plates/"><?php echo esc_html( zusetsu_studio_t( 'svc_go3' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-svc sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-svc sp-reveal sp-reveal--up"><!-- wp:html -->
<svg class="zs-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="9" width="20" height="6" rx="1"/><path d="M6 9v3M10 9v2M14 9v3M18 9v2"/></svg>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"zs-h3 zs-h3--sm"} -->
<h3 class="wp-block-heading zs-h3 zs-h3--sm"><?php echo esc_html( zusetsu_studio_t( 'svc_t4' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body"} -->
<p class="zs-body"><?php echo esc_html( zusetsu_studio_t( 'svc_p4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-svc__price"} -->
<p class="zs-svc__price"><?php echo esc_html( zusetsu_studio_t( 'svc_pr4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"zs-svc__go"} -->
<p class="zs-svc__go"><a href="/museum-plates/"><?php echo esc_html( zusetsu_studio_t( 'svc_go4' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--rows","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--rows"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:group {"className":"zs-rows sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group zs-rows sp-stagger"><!-- wp:group {"className":"zs-row2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-row2 sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"large","className":"zs-h2 zs-h2--md"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--md has-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'services_s0_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body zs-body--lg"} -->
<p class="zs-body zs-body--lg"><?php echo esc_html( zusetsu_studio_t( 'services_s0_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-row2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-row2 sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"large","className":"zs-h2 zs-h2--md"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--md has-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'services_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body zs-body--lg"} -->
<p class="zs-body zs-body--lg"><?php echo esc_html( zusetsu_studio_t( 'services_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-row2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-row2 sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"large","className":"zs-h2 zs-h2--md"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--md has-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'services_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body zs-body--lg"} -->
<p class="zs-body zs-body--lg"><?php echo esc_html( zusetsu_studio_t( 'services_s2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-row2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-row2 sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"large","className":"zs-h2 zs-h2--md"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--md has-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'services_s3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body zs-body--lg"} -->
<p class="zs-body zs-body--lg"><?php echo esc_html( zusetsu_studio_t( 'services_s3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-close","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-close"><!-- wp:group {"className":"zs-in zs-close__in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in zs-close__in"><!-- wp:group {"className":"zs-close__t","layout":{"type":"default"}} -->
<div class="wp-block-group zs-close__t"><!-- wp:heading {"level":3,"className":"zs-close__h"} -->
<h3 class="wp-block-heading zs-close__h"><?php echo esc_html( zusetsu_studio_t( 'close_h3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-close__p"} -->
<p class="zs-close__p"><?php echo esc_html( zusetsu_studio_t( 'promise' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"zs-btns"} -->
<div class="wp-block-buttons zs-btns"><!-- wp:button {"className":"zs-btn zs-btn--white zs-btn--arrow"} -->
<div class="wp-block-button zs-btn zs-btn--white zs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( zusetsu_studio_t( 'close_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
