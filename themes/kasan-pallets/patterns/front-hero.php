<?php
/**
 * Title: Home: tick-line strip hero
 * Slug: kasan-pallets/front-hero
 * Categories: kasan-pallets
 * Keywords: pallet pool, depot, landing
 * Viewport Width: 1440
 * Description: Solid pale-olive panel with the headline and lead, a 1px T-capped tick line dropping into a wide framed photo window with parallax, and a row of three frosted cards across its foot.
 */
?>
<!-- wp:group {"className":"kp-hero","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-hero"><!-- wp:group {"className":"kp-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group kp-hero__panel"><!-- wp:group {"className":"kp-hero__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kp-hero__txt"><!-- wp:paragraph {"className":"kp-eyebrow"} -->
<p class="kp-eyebrow"><?php echo esc_html( kasan_pallets_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kp-h1"} -->
<h1 class="wp-block-heading kp-h1"><?php echo kasan_pallets_lines( 'hero_h1' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"kp-hero__lead"} -->
<p class="kp-hero__lead"><?php echo esc_html( kasan_pallets_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-hero__window sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kp-hero__window sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-hero__img"} -->
<figure class="wp-block-image size-full kp-hero__img"><img src="<?php echo kasan_pallets_img( 'p01-hero-dock.webp' ); ?>" alt="<?php echo kasan_pallets_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-cardrow","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cardrow"><!-- wp:group {"className":"kp-card","layout":{"type":"default"}} -->
<div class="wp-block-group kp-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-card__thumb"} -->
<figure class="wp-block-image size-full kp-card__thumb"><img src="<?php echo kasan_pallets_img( 'p02-ends.webp' ); ?>" alt="<?php echo kasan_pallets_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kp-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kp-card__txt"><!-- wp:paragraph {"className":"kp-card__n"} -->
<p class="kp-card__n"><?php echo esc_html( kasan_pallets_t( 'card1_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--sm"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--sm"><a href="#types"><?php echo esc_html( kasan_pallets_t( 'card1_t' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-card__l"} -->
<p class="kp-card__l"><?php echo esc_html( kasan_pallets_t( 'card1_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:html -->
<span class="kp-card__chev" aria-hidden="true"></span>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-card","layout":{"type":"default"}} -->
<div class="wp-block-group kp-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-card__thumb"} -->
<figure class="wp-block-image size-full kp-card__thumb"><img src="<?php echo kasan_pallets_img( 'p03-desk.webp' ); ?>" alt="<?php echo kasan_pallets_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kp-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kp-card__txt"><!-- wp:paragraph {"className":"kp-card__n"} -->
<p class="kp-card__n"><?php echo esc_html( kasan_pallets_t( 'card2_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--sm"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--sm"><a href="<?php echo kasan_pallets_url( '/open-an-account/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'card2_t' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-card__l"} -->
<p class="kp-card__l"><?php echo esc_html( kasan_pallets_t( 'card2_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:html -->
<span class="kp-card__chev" aria-hidden="true"></span>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-card","layout":{"type":"default"}} -->
<div class="wp-block-group kp-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-card__thumb"} -->
<figure class="wp-block-image size-full kp-card__thumb"><img src="<?php echo kasan_pallets_img( 'p04-clipboard.webp' ); ?>" alt="<?php echo kasan_pallets_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kp-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kp-card__txt"><!-- wp:paragraph {"className":"kp-card__n"} -->
<p class="kp-card__n"><?php echo esc_html( kasan_pallets_t( 'card3_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--sm"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--sm"><a href="#account"><?php echo esc_html( kasan_pallets_t( 'card3_t' ) ); ?></a></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-card__l"} -->
<p class="kp-card__l"><?php echo esc_html( kasan_pallets_t( 'card3_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:html -->
<span class="kp-card__chev" aria-hidden="true"></span>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
