<?php
/**
 * Title: Home: plate hero
 * Slug: mihari-photograph/front-hero
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: Split photo right: the headline and lead beside a matted 4:5 plate that crossfades through three buildings, a centred caption line and the commission timeline on a 1px hairline with an Index toggle.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mp-hero","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull mp-hero"><!-- wp:group {"className":"mp-in mp-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-hero__grid"><!-- wp:group {"className":"mp-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group mp-hero__text"><!-- wp:paragraph {"className":"mp-eyebrow"} -->
<p class="mp-eyebrow"><?php echo esc_html( mihari_photograph_t( 'h_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"mp-h1"} -->
<h1 class="wp-block-heading mp-h1"><?php echo esc_html( mihari_photograph_t( 'h_title' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mp-lead"} -->
<p class="mp-lead"><?php echo esc_html( mihari_photograph_t( 'h_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mp-hero__btns","layout":{"type":"flex"}} -->
<div class="wp-block-group mp-hero__btns"><!-- wp:buttons {"className":"mp-btns"} -->
<div class="wp-block-buttons mp-btns"><!-- wp:button {"className":"mp-btn"} -->
<div class="wp-block-button mp-btn"><a class="wp-block-button__link wp-element-button" href="#commissions"><?php echo esc_html( mihari_photograph_t( 'h_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"mp-textlink"} -->
<p class="mp-textlink"><a href="/contact/"><?php echo esc_html( mihari_photograph_t( 'h_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"mp-facts"} -->
<p class="mp-facts"><?php echo esc_html( mihari_photograph_t( 'h_facts' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-hero__plate","layout":{"type":"default"}} -->
<div class="wp-block-group mp-hero__plate"><!-- wp:group {"className":"mp-plate","layout":{"type":"default"}} -->
<div class="wp-block-group mp-plate"><!-- wp:group {"className":"mp-stack","layout":{"type":"default"}} -->
<div class="wp-block-group mp-stack"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mp-slide is-active"} -->
<figure class="wp-block-image size-full mp-slide is-active"><img src="<?php echo mihari_photograph_img( 'hero-stair.webp' ); ?>" alt="<?php echo mihari_photograph_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mp-slide"} -->
<figure class="wp-block-image size-full mp-slide"><img src="<?php echo mihari_photograph_img( 'hero-hall.webp' ); ?>" alt="<?php echo mihari_photograph_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mp-slide"} -->
<figure class="wp-block-image size-full mp-slide"><img src="<?php echo mihari_photograph_img( 'hero-court.webp' ); ?>" alt="<?php echo mihari_photograph_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:html -->
<button type="button" class="mp-chev mp-chev--prev" data-dir="prev" aria-label="<?php echo mihari_photograph_a( 'h_prev' ); ?>"><svg viewBox="0 0 18 36" width="18" height="36" aria-hidden="true" focusable="false"><path d="M16 1 2 18l14 17" fill="none" stroke="currentColor" stroke-width="1"/></svg></button>
<!-- /wp:html --><!-- wp:html -->
<button type="button" class="mp-chev mp-chev--next" data-dir="next" aria-label="<?php echo mihari_photograph_a( 'h_next' ); ?>"><svg viewBox="0 0 18 36" width="18" height="36" aria-hidden="true" focusable="false"><path d="M2 1l14 17L2 35" fill="none" stroke="currentColor" stroke-width="1"/></svg></button>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-caps","layout":{"type":"default"}} -->
<div class="wp-block-group mp-caps"><!-- wp:paragraph {"className":"mp-cap mp-capline is-active"} -->
<p class="mp-cap mp-capline is-active"><?php echo esc_html( mihari_photograph_t( 'h_cap1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-cap mp-capline"} -->
<p class="mp-cap mp-capline"><?php echo esc_html( mihari_photograph_t( 'h_cap2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-cap mp-capline"} -->
<p class="mp-cap mp-capline"><?php echo esc_html( mihari_photograph_t( 'h_cap3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-line","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-line"><!-- wp:paragraph {"className":"mp-line__label"} -->
<p class="mp-line__label"><?php echo esc_html( mihari_photograph_t( 'h_line' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mp-rule","layout":{"type":"default"}} -->
<div class="wp-block-group mp-rule"><!-- wp:group {"className":"mp-ticks","layout":{"type":"default"}} -->
<div class="wp-block-group mp-ticks"><!-- wp:group {"className":"mp-tick mp-tick--1","layout":{"type":"default"}} -->
<div class="wp-block-group mp-tick mp-tick--1"><!-- wp:paragraph {"className":"mp-tick__y"} -->
<p class="mp-tick__y"><?php echo esc_html( mihari_photograph_t( 't1y' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-tick__n"} -->
<p class="mp-tick__n"><?php echo esc_html( mihari_photograph_t( 't1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-tick mp-tick--2","layout":{"type":"default"}} -->
<div class="wp-block-group mp-tick mp-tick--2"><!-- wp:paragraph {"className":"mp-tick__y"} -->
<p class="mp-tick__y"><?php echo esc_html( mihari_photograph_t( 't2y' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-tick__n"} -->
<p class="mp-tick__n"><?php echo esc_html( mihari_photograph_t( 't2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-tick mp-tick--3","layout":{"type":"default"}} -->
<div class="wp-block-group mp-tick mp-tick--3"><!-- wp:paragraph {"className":"mp-tick__y"} -->
<p class="mp-tick__y"><?php echo esc_html( mihari_photograph_t( 't3y' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-tick__n"} -->
<p class="mp-tick__n"><?php echo esc_html( mihari_photograph_t( 't3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-tick mp-tick--4 mp-tick--p0 is-active","layout":{"type":"default"}} -->
<div class="wp-block-group mp-tick mp-tick--4 mp-tick--p0 is-active"><!-- wp:paragraph {"className":"mp-tick__y"} -->
<p class="mp-tick__y"><?php echo esc_html( mihari_photograph_t( 't4y' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-tick__n"} -->
<p class="mp-tick__n"><?php echo esc_html( mihari_photograph_t( 't4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-tick mp-tick--5 mp-tick--p1","layout":{"type":"default"}} -->
<div class="wp-block-group mp-tick mp-tick--5 mp-tick--p1"><!-- wp:paragraph {"className":"mp-tick__y"} -->
<p class="mp-tick__y"><?php echo esc_html( mihari_photograph_t( 't5y' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-tick__n"} -->
<p class="mp-tick__n"><?php echo esc_html( mihari_photograph_t( 't5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-tick mp-tick--6 mp-tick--p2","layout":{"type":"default"}} -->
<div class="wp-block-group mp-tick mp-tick--6 mp-tick--p2"><!-- wp:paragraph {"className":"mp-tick__y"} -->
<p class="mp-tick__y"><?php echo esc_html( mihari_photograph_t( 't6y' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-tick__n"} -->
<p class="mp-tick__n"><?php echo esc_html( mihari_photograph_t( 't6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-line__foot","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-line__foot"><!-- wp:details {"className":"mp-index"} -->
<details class="wp-block-details mp-index"><summary><?php echo esc_html( mihari_photograph_t( 'idx' ) ); ?></summary><!-- wp:paragraph {"className":"mp-index__list"} -->
<p class="mp-index__list"><a href="#c-2014"><?php echo esc_html( mihari_photograph_t( 't1y' ) ); ?> <?php echo esc_html( mihari_photograph_t( 't1' ) ); ?></a> · <a href="#c-2016"><?php echo esc_html( mihari_photograph_t( 't2y' ) ); ?> <?php echo esc_html( mihari_photograph_t( 't2' ) ); ?></a> · <a href="#c-2018"><?php echo esc_html( mihari_photograph_t( 't3y' ) ); ?> <?php echo esc_html( mihari_photograph_t( 't3' ) ); ?></a> · <a href="#c-2021"><?php echo esc_html( mihari_photograph_t( 't4y' ) ); ?> <?php echo esc_html( mihari_photograph_t( 't4' ) ); ?></a> · <a href="#c-2023"><?php echo esc_html( mihari_photograph_t( 't5y' ) ); ?> <?php echo esc_html( mihari_photograph_t( 't5' ) ); ?></a> · <a href="#c-2026"><?php echo esc_html( mihari_photograph_t( 't6y' ) ); ?> <?php echo esc_html( mihari_photograph_t( 't6' ) ); ?></a></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
