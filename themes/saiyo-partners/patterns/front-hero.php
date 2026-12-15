<?php
/**
 * Title: Home: split photo-left hero, red claim band, logo bar
 * Slug: saiyo-partners/front-hero
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Photo window left with two chips, vermilion band with the claim below it, statement and CTA right, charcoal 80px logo bar at the foot.
 */
?>
<!-- wp:group {"className":"sy-hero","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sy-hero" id="top"><!-- wp:group {"className":"sy-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sy-hero__grid"><!-- wp:group {"className":"sy-hero__left","layout":{"type":"default"}} -->
<div class="wp-block-group sy-hero__left"><!-- wp:group {"className":"sy-hero__win","layout":{"type":"default"}} -->
<div class="wp-block-group sy-hero__win"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sy-hero__photo sp-parallax"} -->
<figure class="wp-block-image size-full sy-hero__photo sp-parallax"><img src="<?php echo saiyo_partners_img( 'hero-breakfast.webp' ); ?>" alt="<?php echo saiyo_partners_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sy-hero__chips","layout":{"type":"default"}} -->
<div class="wp-block-group sy-hero__chips"><!-- wp:paragraph {"className":"sy-chip"} -->
<p class="sy-chip"><?php echo esc_html( saiyo_partners_t( 'chip1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-chip"} -->
<p class="sy-chip"><?php echo esc_html( saiyo_partners_t( 'chip2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-hero__band","layout":{"type":"default"}} -->
<div class="wp-block-group sy-hero__band"><!-- wp:heading {"level":1,"className":"sy-h1"} -->
<h1 class="wp-block-heading sy-h1"><span class="sy-h1__l1"><?php echo esc_html( saiyo_partners_t( 'h1a' ) ); ?></span><br><span class="sy-h1__l2 sy-skew"><?php echo esc_html( saiyo_partners_t( 'h1b' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-hero__right","layout":{"type":"default"}} -->
<div class="wp-block-group sy-hero__right"><!-- wp:paragraph {"className":"sy-kicker"} -->
<p class="sy-kicker"><?php echo esc_html( saiyo_partners_t( 'kick' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-statement"} -->
<p class="sy-statement"><?php echo esc_html( saiyo_partners_t( 'hero_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-facts","layout":{"type":"default"}} -->
<div class="wp-block-group sy-facts"><!-- wp:group {"className":"sy-fact","layout":{"type":"default"}} -->
<div class="wp-block-group sy-fact"><!-- wp:paragraph {"className":"sy-fact__n"} -->
<p class="sy-fact__n">2016</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fact__l"} -->
<p class="sy-fact__l"><?php echo esc_html( saiyo_partners_t( 'f1l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-fact","layout":{"type":"default"}} -->
<div class="wp-block-group sy-fact"><!-- wp:paragraph {"className":"sy-fact__n"} -->
<p class="sy-fact__n">38</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fact__l"} -->
<p class="sy-fact__l"><?php echo esc_html( saiyo_partners_t( 'f2l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-fact","layout":{"type":"default"}} -->
<div class="wp-block-group sy-fact"><!-- wp:paragraph {"className":"sy-fact__n"} -->
<p class="sy-fact__n">7</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-fact__l"} -->
<p class="sy-fact__l"><?php echo esc_html( saiyo_partners_t( 'f3l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cta","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cta"><!-- wp:group {"className":"sy-in sy-cta__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-cta__in"><!-- wp:paragraph {"className":"sy-cta__t"} -->
<p class="sy-cta__t"><a href="/contact/"><?php echo esc_html( saiyo_partners_t( 'cta_t' ) ); ?><svg class="sy-arrow" viewBox="0 0 28 28" width="28" height="28" aria-hidden="true"><path d="M7 21 21 7M10 7h11v11" fill="none" stroke="currentColor" stroke-width="3"/></svg></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cta__s"} -->
<p class="sy-cta__s"><span><?php echo esc_html( saiyo_partners_t( 'cta_s' ) ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-bar","layout":{"type":"default"}} -->
<div class="wp-block-group sy-bar"><!-- wp:paragraph {"className":"sy-chip sy-chip--line"} -->
<p class="sy-chip sy-chip--line"><?php echo esc_html( saiyo_partners_t( 'briefed' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-bar__marq sp-marquee","layout":{"type":"default"}} -->
<div class="wp-block-group sy-bar__marq sp-marquee"><!-- wp:group {"className":"sy-bar__run","layout":{"type":"default"}} -->
<div class="wp-block-group sy-bar__run"><!-- wp:paragraph {"className":"sy-names"} -->
<p class="sy-names"><span><?php echo esc_html( saiyo_partners_t( 'logo0' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo1' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo2' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo3' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo4' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo5' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo6' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo7' ) ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-bar__run","layout":{"type":"default"}} -->
<div class="wp-block-group sy-bar__run" aria-hidden="true"><!-- wp:paragraph {"className":"sy-names"} -->
<p class="sy-names" aria-hidden="true"><span><?php echo esc_html( saiyo_partners_t( 'logo0' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo1' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo2' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo3' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo4' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo5' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo6' ) ); ?></span> <span><?php echo esc_html( saiyo_partners_t( 'logo7' ) ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sy-bar__go"} -->
<p class="sy-bar__go"><a class="sy-disc" href="/cases/" aria-label="<?php echo saiyo_partners_a( 'a_cases' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
