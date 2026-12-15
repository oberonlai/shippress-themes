<?php
/**
 * Title: Home: split photo hero with solid vermilion panel and docked booking bar
 * Slug: hyoban-partners/front-hero
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three overhead briefing photographs cross-fading on the left, a solid vermilion panel with the claim on the right, and a white booking bar docked across the seam.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hp-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-hero"><!-- wp:group {"className":"hp-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group hp-hero__grid"><!-- wp:group {"className":"hp-hero__photo","layout":{"type":"default"}} -->
<div class="wp-block-group hp-hero__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hp-kv hp-kv--1"} -->
<figure class="wp-block-image size-full hp-kv hp-kv--1"><img src="<?php echo hyoban_partners_img( 'hero-table.webp' ); ?>" alt="<?php echo hyoban_partners_a( 'alt_hero1' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hp-kv hp-kv--2"} -->
<figure class="wp-block-image size-full hp-kv hp-kv--2"><img src="<?php echo hyoban_partners_img( 'hero-notes.webp' ); ?>" alt="<?php echo hyoban_partners_a( 'alt_hero2' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hp-kv hp-kv--3"} -->
<figure class="wp-block-image size-full hp-kv hp-kv--3"><img src="<?php echo hyoban_partners_img( 'hero-whiteboard.webp' ); ?>" alt="<?php echo hyoban_partners_a( 'alt_hero3' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group hp-hero__panel"><!-- wp:paragraph {"className":"hp-eyebrow hp-eyebrow--on-red"} -->
<p class="hp-eyebrow hp-eyebrow--on-red"><?php echo esc_html( hyoban_partners_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"hp-h1"} -->
<h1 class="wp-block-heading hp-h1"><?php echo esc_html( hyoban_partners_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hp-lede"} -->
<p class="hp-lede"><?php echo esc_html( hyoban_partners_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hp-hero__cta","layout":{"type":"default"}} -->
<div class="wp-block-group hp-hero__cta"><!-- wp:paragraph {"className":"hp-btn hp-btn--white"} -->
<p class="hp-btn hp-btn--white"><a href="#calendar"><?php echo esc_html( hyoban_partners_t( 'cta' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-textlink"} -->
<p class="hp-textlink"><a href="#session"><?php echo esc_html( hyoban_partners_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-bar","layout":{"type":"default"}} -->
<div class="wp-block-group hp-bar"><!-- wp:paragraph {"className":"hp-bar__label"} -->
<p class="hp-bar__label"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M5 4h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Zm1 5v9h12V9H6Zm2-6h2v3H8V3Zm6 0h2v3h-2V3Z" fill="currentColor"/></svg><span><?php echo esc_html( hyoban_partners_t( 'bar_label' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hp-bar__tabs","layout":{"type":"default"}} -->
<div class="wp-block-group hp-bar__tabs"><!-- wp:paragraph {"className":"hp-tab"} -->
<p class="hp-tab"><a href="#calendar"><span class="hp-tab__d"><?php echo esc_html( hyoban_partners_t( 'bar_d1' ) ); ?></span><span class="hp-tab__s"><?php echo esc_html( hyoban_partners_t( 'bar_s1' ) ); ?></span></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-tab"} -->
<p class="hp-tab"><a href="#calendar"><span class="hp-tab__d"><?php echo esc_html( hyoban_partners_t( 'bar_d2' ) ); ?></span><span class="hp-tab__s"><?php echo esc_html( hyoban_partners_t( 'bar_s2' ) ); ?></span></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-tab"} -->
<p class="hp-tab"><a href="#calendar"><span class="hp-tab__d"><?php echo esc_html( hyoban_partners_t( 'bar_d3' ) ); ?></span><span class="hp-tab__s"><?php echo esc_html( hyoban_partners_t( 'bar_s3' ) ); ?></span></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-tab"} -->
<p class="hp-tab"><a href="#calendar"><span class="hp-tab__d"><?php echo esc_html( hyoban_partners_t( 'bar_d4' ) ); ?></span><span class="hp-tab__s"><?php echo esc_html( hyoban_partners_t( 'bar_s4' ) ); ?></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"hp-btn hp-btn--red hp-bar__btn"} -->
<p class="hp-btn hp-btn--red hp-bar__btn"><a href="#calendar"><?php echo esc_html( hyoban_partners_t( 'bar_btn' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
