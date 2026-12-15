<?php
/**
 * Title: Home: collage hero with ink name panel and card row
 * Slug: kessan-editor/front-hero
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three equal columns: ink panel with the editor name, a lit centre spread with parallax, dimmed neighbours; a white sheet of four report cover cards on grey mats with docked print-date tabs.
 */
?>
<!-- wp:group {"align":"full","className":"ke-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ke-hero"><!-- wp:group {"align":"full","className":"ke-collage","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ke-collage"><!-- wp:group {"className":"ke-col ke-col--1","layout":{"type":"default"}} -->
<div class="wp-block-group ke-col ke-col--1"><!-- wp:group {"className":"ke-panel","layout":{"type":"default"}} -->
<div class="wp-block-group ke-panel"><!-- wp:paragraph {"className":"ke-kicker"} -->
<p class="ke-kicker"><?php echo esc_html( kessan_editor_t( 'hero_kicker' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ke-h1"} -->
<h1 class="wp-block-heading ke-h1"><?php echo esc_html( kessan_editor_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-lead"} -->
<p class="ke-lead"><?php echo esc_html( kessan_editor_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ke-btns"} -->
<div class="wp-block-buttons ke-btns"><!-- wp:button {"className":"ke-pill ke-pill--light"} -->
<div class="wp-block-button ke-pill ke-pill--light"><a class="wp-block-button__link wp-element-button" href="/reports/"><?php echo esc_html( kessan_editor_t( 'hero_cta' ) ); ?><span class="ke-pill__disc"><svg class="ke-chev" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2"/></svg></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","className":"ke-ph ke-ph--dim"} -->
<figure class="wp-block-image size-full ke-ph ke-ph--dim"><img src="<?php echo kessan_editor_img( 'hero-proofs.webp' ); ?>" alt="<?php echo kessan_editor_a( 'alt_proofs' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-col ke-col--2","layout":{"type":"default"}} -->
<div class="wp-block-group ke-col ke-col--2"><!-- wp:image {"sizeSlug":"full","className":"ke-lit sp-parallax"} -->
<figure class="wp-block-image size-full ke-lit sp-parallax"><img src="<?php echo kessan_editor_img( 'hero-spread.webp' ); ?>" alt="<?php echo kessan_editor_a( 'alt_spread' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --><!-- wp:html -->
<svg class="ke-marks" viewBox="0 0 300 400" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M196 96c-30-22-72-6-66 24s56 34 72 8-12-52-44-52" fill="none" stroke="#C4452D" stroke-width="2" stroke-linecap="round"/><path d="M18 150h26M18 232h20" fill="none" stroke="#C4452D" stroke-width="2" stroke-linecap="round"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-col ke-col--3","layout":{"type":"default"}} -->
<div class="wp-block-group ke-col ke-col--3"><!-- wp:image {"sizeSlug":"full","className":"ke-ph ke-ph--dim"} -->
<figure class="wp-block-image size-full ke-ph ke-ph--dim"><img src="<?php echo kessan_editor_img( 'hero-bound.webp' ); ?>" alt="<?php echo kessan_editor_a( 'alt_bound' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"full","className":"ke-ph ke-ph--dim"} -->
<figure class="wp-block-image size-full ke-ph ke-ph--dim"><img src="<?php echo kessan_editor_img( 'hero-hands.webp' ); ?>" alt="<?php echo kessan_editor_a( 'alt_hands' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-shelf","layout":{"type":"default"}} -->
<div class="wp-block-group ke-shelf"><!-- wp:group {"className":"ke-shelf__in","layout":{"type":"default"}} -->
<div class="wp-block-group ke-shelf__in"><!-- wp:group {"className":"ke-shelf__head","layout":{"type":"default"}} -->
<div class="wp-block-group ke-shelf__head"><!-- wp:paragraph {"className":"ke-dash"} -->
<p class="ke-dash"><?php echo esc_html( kessan_editor_t( 'shelf_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ke-shelf__nav","layout":{"type":"default"}} -->
<div class="wp-block-group ke-shelf__nav"><!-- wp:html -->
<span class="ke-dots" aria-hidden="true"><i class="is-on"></i><i></i><i></i><i></i></span><a class="ke-arrow" href="/reports/" aria-label="<?php echo kessan_editor_a( 'shelf_arrow' ); ?>"><svg class="ke-chev" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-cards","layout":{"type":"default"}} -->
<div class="wp-block-group ke-cards"><!-- wp:group {"className":"ke-card","layout":{"type":"default"}} -->
<div class="wp-block-group ke-card"><!-- wp:group {"className":"ke-mat","layout":{"type":"default"}} -->
<div class="wp-block-group ke-mat"><!-- wp:image {"sizeSlug":"full","className":"ke-cover"} -->
<figure class="wp-block-image size-full ke-cover"><img src="<?php echo kessan_editor_img( 'cover-01.webp' ); ?>" alt="<?php echo kessan_editor_a( 'cover_c1' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ke-tab"} -->
<p class="ke-tab"><?php echo esc_html( kessan_editor_t( 'card1_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group ke-card__txt"><!-- wp:paragraph {"className":"ke-dash"} -->
<p class="ke-dash"><?php echo esc_html( kessan_editor_t( 'card1_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-card__t"} -->
<h3 class="wp-block-heading ke-card__t"><?php echo esc_html( kessan_editor_t( 'card1_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-card","layout":{"type":"default"}} -->
<div class="wp-block-group ke-card"><!-- wp:group {"className":"ke-mat","layout":{"type":"default"}} -->
<div class="wp-block-group ke-mat"><!-- wp:image {"sizeSlug":"full","className":"ke-cover"} -->
<figure class="wp-block-image size-full ke-cover"><img src="<?php echo kessan_editor_img( 'cover-02.webp' ); ?>" alt="<?php echo kessan_editor_a( 'cover_c2' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ke-tab"} -->
<p class="ke-tab"><?php echo esc_html( kessan_editor_t( 'card2_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group ke-card__txt"><!-- wp:paragraph {"className":"ke-dash"} -->
<p class="ke-dash"><?php echo esc_html( kessan_editor_t( 'card2_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-card__t"} -->
<h3 class="wp-block-heading ke-card__t"><?php echo esc_html( kessan_editor_t( 'card2_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-card","layout":{"type":"default"}} -->
<div class="wp-block-group ke-card"><!-- wp:group {"className":"ke-mat","layout":{"type":"default"}} -->
<div class="wp-block-group ke-mat"><!-- wp:image {"sizeSlug":"full","className":"ke-cover"} -->
<figure class="wp-block-image size-full ke-cover"><img src="<?php echo kessan_editor_img( 'cover-03.webp' ); ?>" alt="<?php echo kessan_editor_a( 'cover_c3' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ke-tab"} -->
<p class="ke-tab"><?php echo esc_html( kessan_editor_t( 'card3_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group ke-card__txt"><!-- wp:paragraph {"className":"ke-dash"} -->
<p class="ke-dash"><?php echo esc_html( kessan_editor_t( 'card3_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-card__t"} -->
<h3 class="wp-block-heading ke-card__t"><?php echo esc_html( kessan_editor_t( 'card3_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-card","layout":{"type":"default"}} -->
<div class="wp-block-group ke-card"><!-- wp:group {"className":"ke-mat","layout":{"type":"default"}} -->
<div class="wp-block-group ke-mat"><!-- wp:image {"sizeSlug":"full","className":"ke-cover"} -->
<figure class="wp-block-image size-full ke-cover"><img src="<?php echo kessan_editor_img( 'cover-04.webp' ); ?>" alt="<?php echo kessan_editor_a( 'cover_c4' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ke-tab"} -->
<p class="ke-tab"><?php echo esc_html( kessan_editor_t( 'card4_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group ke-card__txt"><!-- wp:paragraph {"className":"ke-dash"} -->
<p class="ke-dash"><?php echo esc_html( kessan_editor_t( 'card4_c' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-card__t"} -->
<h3 class="wp-block-heading ke-card__t"><?php echo esc_html( kessan_editor_t( 'card4_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
