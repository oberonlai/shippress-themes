<?php
/**
 * Title: Home: split photo and slate panel hero with a six-week timeline
 * Slug: nedan-partners/front-hero
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: Photo bleeding off the left edge with parallax, a solid slate panel with the practice name, a two-line headline, lede and booking button, a small second photo floating over the panel corner and the six-week line under both.
 */
?>
<!-- wp:group {"className":"np-hero","tagName":"section","anchor":"top","align":"full","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull np-hero">
<!-- wp:group {"className":"np-hero__stage","layout":{"type":"default"}} -->
<div class="wp-block-group np-hero__stage"><!-- wp:group {"className":"np-hero__media","layout":{"type":"default"}} -->
<div class="wp-block-group np-hero__media"><!-- wp:group {"className":"np-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-hero__k1"} -->
<figure class="wp-block-image size-full np-hero__k1"><img src="<?php echo nedan_partners_img( 'k1.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_k1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-hero__k2w sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-hero__k2w sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-hero__k2"} -->
<figure class="wp-block-image size-full np-hero__k2"><img src="<?php echo nedan_partners_img( 'k2.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_k2' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group np-hero__panel"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-hero__name"} -->
<p class="np-hero__name"><?php echo esc_html( nedan_partners_t( 'hero_name' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"np-h1"} -->
<h1 class="wp-block-heading np-h1"><?php echo esc_html( nedan_partners_t( 'hero_h1a' ) ); ?><br><?php echo esc_html( nedan_partners_t( 'hero_h1b' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-lede"} -->
<p class="np-lede"><?php echo esc_html( nedan_partners_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"np-hero__act","layout":{"type":"default"}} -->
<div class="wp-block-group np-hero__act"><!-- wp:buttons {"className":"np-btns"} -->
<div class="wp-block-buttons np-btns"><!-- wp:button {"className":"np-btn"} -->
<div class="wp-block-button np-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo nedan_partners_url( '/diagnostic/' ); ?>"><?php echo esc_html( nedan_partners_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"np-uline"} -->
<p class="np-uline"><a href="#six-weeks"><?php echo esc_html( nedan_partners_t( 'hero_weeks' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="np-tl"><p class="np-eyebrow np-tl__eb"><?php echo esc_html( nedan_partners_t( 'tl_eyebrow' ) ); ?></p><div class="np-tl__rail"><ol class="np-tl__list"><li class="np-tl__t" style="--i:0"><a href="<?php echo nedan_partners_url( '/method/#week-1' ); ?>"><span class="np-tl__n">W1</span><span class="np-tl__l"><?php echo esc_html( nedan_partners_t( 'tl_w1' ) ); ?></span></a></li><li class="np-tl__t" style="--i:1"><a href="<?php echo nedan_partners_url( '/method/#week-2' ); ?>"><span class="np-tl__n">W2</span><span class="np-tl__l"><?php echo esc_html( nedan_partners_t( 'tl_w2' ) ); ?></span></a></li><li class="np-tl__t" style="--i:2"><a href="<?php echo nedan_partners_url( '/method/#week-3' ); ?>"><span class="np-tl__n">W3</span><span class="np-tl__l"><?php echo esc_html( nedan_partners_t( 'tl_w3' ) ); ?></span></a></li><li class="np-tl__t" style="--i:3"><a href="<?php echo nedan_partners_url( '/method/#week-4' ); ?>"><span class="np-tl__n">W4</span><span class="np-tl__l"><?php echo esc_html( nedan_partners_t( 'tl_w4' ) ); ?></span></a></li><li class="np-tl__t" style="--i:4"><a href="<?php echo nedan_partners_url( '/method/#week-5' ); ?>"><span class="np-tl__n">W5</span><span class="np-tl__l"><?php echo esc_html( nedan_partners_t( 'tl_w5' ) ); ?></span></a></li><li class="np-tl__t" style="--i:5"><a href="<?php echo nedan_partners_url( '/method/#week-6' ); ?>"><span class="np-tl__n">W6</span><span class="np-tl__l"><?php echo esc_html( nedan_partners_t( 'tl_w6' ) ); ?></span></a></li></ol><span class="np-tl__draw" aria-hidden="true"></span><span class="np-tl__end" aria-hidden="true"></span></div></div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
