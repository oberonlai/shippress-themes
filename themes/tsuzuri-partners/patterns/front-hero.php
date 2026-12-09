<?php
/**
 * Title: Front: ruled memo hero with inset illustration and letter-cycle timeline
 * Slug: tsuzuri-partners/front-hero
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Pale desk with tilted slabs, a ruled memo card holding the headline, an inset illustration sheet (parallax) and the five-node letter-cycle timeline.
 */
?>
<!-- wp:group {"anchor":"top","tagName":"section","align":"full","className":"tp-hero","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull tp-hero"><!-- wp:html -->
<span class="tp-slab tp-slab--sun" aria-hidden="true"></span><span class="tp-slab tp-slab--sliver" aria-hidden="true"></span><svg class="tp-scribble" aria-hidden="true" viewBox="0 0 90 150" width="90" height="150" fill="none" stroke="#0B0D2B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 146c-8-30 4-62 30-80 14-10 28-12 38-12"/><path d="M68 40l14 14-18 8"/></svg>
<!-- /wp:html --><!-- wp:group {"className":"tp-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tp-hero__grid"><!-- wp:group {"className":"tp-hero__left","layout":{"type":"default"}} -->
<div class="wp-block-group tp-hero__left"><!-- wp:group {"className":"tp-memo","layout":{"type":"default"}} -->
<div class="wp-block-group tp-memo"><!-- wp:paragraph {"className":"tp-eyebrow"} -->
<p class="tp-eyebrow"><?php echo esc_html( tp_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display","className":"tp-h1"} -->
<h1 class="wp-block-heading tp-h1 has-display-font-size"><?php echo esc_html( tp_t( 'hero_h1a' ) ); ?><span class="tp-nb"><span class="tp-circle"><?php echo esc_html( tp_t( 'hero_h1b' ) ); ?></span><?php echo esc_html( tp_t( 'hero_h1c' ) ); ?></span> <?php echo esc_html( tp_t( 'hero_h1e' ) ); ?> <span class="tp-wave"><?php echo esc_html( tp_t( 'hero_h1d' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tp-lede"} -->
<p class="tp-lede"><?php echo esc_html( tp_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tp-hero__cta","layout":{"type":"default"}} -->
<div class="wp-block-group tp-hero__cta"><!-- wp:buttons {"className":"tp-btns","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-buttons tp-btns"><!-- wp:button {"className":"tp-btn"} -->
<div class="wp-block-button tp-btn"><a class="wp-block-button__link wp-element-button" href="/audit/"><?php echo esc_html( tp_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"tp-link"} -->
<p class="tp-link"><a href="#cycle"><?php echo esc_html( tp_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tp-hero__right","layout":{"type":"default"}} -->
<div class="wp-block-group tp-hero__right"><!-- wp:group {"className":"tp-inset","layout":{"type":"default"}} -->
<div class="wp-block-group tp-inset"><!-- wp:group {"className":"tp-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group tp-sheet"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"tp-inset__clip sp-parallax"} -->
<figure class="wp-block-image size-large tp-inset__clip sp-parallax"><img src="<?php echo tp_img( 'img-01.webp' ); ?>" alt="<?php echo tp_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<p class="tp-ghost tp-ghost--hero" aria-hidden="true">and then?</p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<ol class="tp-timeline" aria-label="<?php echo tp_a( 'tl_label' ); ?>"><li><span class="tp-node" aria-hidden="true"></span><span class="tp-day"><?php echo esc_html( tp_t( 'tl_day' ) ); ?> <span class="sp-count">0</span></span><span class="tp-dname"><?php echo esc_html( tp_t( 'tl_0' ) ); ?></span></li><li><span class="tp-node" aria-hidden="true"></span><span class="tp-day"><?php echo esc_html( tp_t( 'tl_day' ) ); ?> <span class="sp-count">3</span></span><span class="tp-dname"><?php echo esc_html( tp_t( 'tl_3' ) ); ?></span></li><li><span class="tp-node" aria-hidden="true"></span><span class="tp-day"><?php echo esc_html( tp_t( 'tl_day' ) ); ?> <span class="sp-count">14</span></span><span class="tp-dname"><?php echo esc_html( tp_t( 'tl_14' ) ); ?></span></li><li><span class="tp-node" aria-hidden="true"></span><span class="tp-day"><?php echo esc_html( tp_t( 'tl_day' ) ); ?> <span class="sp-count">45</span></span><span class="tp-dname"><?php echo esc_html( tp_t( 'tl_45' ) ); ?></span></li><li><span class="tp-node" aria-hidden="true"></span><span class="tp-day"><?php echo esc_html( tp_t( 'tl_day' ) ); ?> <span class="sp-count">90</span></span><span class="tp-dname"><?php echo esc_html( tp_t( 'tl_90' ) ); ?></span></li></ol>
<!-- /wp:html --></section>
<!-- /wp:group -->
