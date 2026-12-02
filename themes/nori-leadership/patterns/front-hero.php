<?php
/**
 * Title: Home: split hero with the ninety-day timeline
 * Slug: nori-leadership/front-hero
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Home: ink panel and photo split hero with a sawtooth timeline
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"nl-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nl-hero"><!-- wp:group {"className":"nl-hero__split","layout":{"type":"default"}} -->
<div class="wp-block-group nl-hero__split"><!-- wp:group {"className":"nl-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group nl-hero__panel"><!-- wp:group {"className":"nl-chips nl-chips--sm nl-chips--on-ink","layout":{"type":"default"}} -->
<div class="wp-block-group nl-chips nl-chips--sm nl-chips--on-ink"><!-- wp:paragraph {"className":"nl-chip nl-chip--pale"} -->
<p class="nl-chip nl-chip--pale"><?php echo esc_html( nori_leadership_t( 'hero_chip1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-chip nl-chip--ink"} -->
<p class="nl-chip nl-chip--ink"><?php echo esc_html( nori_leadership_t( 'hero_chip2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1,"className":"nl-hero__h1"} -->
<h1 class="wp-block-heading nl-hero__h1"><span class="nl-line"><span><?php echo esc_html( nori_leadership_t( 'hero_l1' ) ); ?></span></span><span class="nl-line"><span><?php echo esc_html( nori_leadership_t( 'hero_l2' ) ); ?></span></span><span class="nl-line nl-step"><span><?php echo esc_html( nori_leadership_t( 'hero_l3' ) ); ?></span></span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nl-hero__lead"} -->
<p class="nl-hero__lead"><?php echo esc_html( nori_leadership_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"nl-hero__actions","layout":{"type":"default"}} -->
<div class="wp-block-group nl-hero__actions"><!-- wp:buttons {"className":"nl-btns"} -->
<div class="wp-block-buttons nl-btns"><!-- wp:button {"className":"nl-btn nl-btn--arrow"} -->
<div class="wp-block-button nl-btn nl-btn--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo nori_leadership_url( '/first-conversation/' ); ?>"><?php echo esc_html( nori_leadership_t( 'hero_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"nl-hero__link"} -->
<p class="nl-hero__link"><a href="<?php echo nori_leadership_url( '/ninety-days/' ); ?>"><?php echo esc_html( nori_leadership_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nl-hero__photo sp-parallax"} -->
<figure class="wp-block-image size-full nl-hero__photo sp-parallax"><img src="<?php echo nori_leadership_img( 'img-01.webp' ); ?>" alt="<?php echo nori_leadership_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-hero__timeline","layout":{"type":"default"}} -->
<div class="wp-block-group nl-hero__timeline"><!-- wp:html -->
<svg class="nori-seam nori-seam--up" viewBox="0 0 1000 75" preserveAspectRatio="none" aria-hidden="true" focusable="false"><polygon points="0,0 0,75 100,75"/><polygon points="100,0 100,75 200,75"/><polygon points="200,0 200,75 300,75"/><polygon points="300,0 300,75 400,75"/><polygon points="400,0 400,75 500,75"/><polygon points="500,0 500,75 600,75"/><polygon points="600,0 600,75 700,75"/><polygon points="700,0 700,75 800,75"/><polygon points="800,0 800,75 900,75"/><polygon points="900,0 900,75 1000,75"/></svg>
<!-- /wp:html -->

<!-- wp:group {"className":"nl-hero__band","layout":{"type":"default"}} -->
<div class="wp-block-group nl-hero__band"><!-- wp:group {"className":"nl-stages","layout":{"type":"default"}} -->
<div class="wp-block-group nl-stages"><!-- wp:group {"className":"nl-stage nl-stage--now","layout":{"type":"default"}} -->
<div class="wp-block-group nl-stage nl-stage--now"><!-- wp:paragraph {"className":"nl-stage__c"} -->
<p class="nl-stage__c"><?php echo esc_html( nori_leadership_t( 'st1_c' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-stage__t"} -->
<p class="nl-stage__t"><?php echo esc_html( nori_leadership_t( 'st1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-stage","layout":{"type":"default"}} -->
<div class="wp-block-group nl-stage"><!-- wp:paragraph {"className":"nl-stage__c"} -->
<p class="nl-stage__c"><?php echo esc_html( nori_leadership_t( 'st2_c' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-stage__t"} -->
<p class="nl-stage__t"><?php echo esc_html( nori_leadership_t( 'st2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-stage","layout":{"type":"default"}} -->
<div class="wp-block-group nl-stage"><!-- wp:paragraph {"className":"nl-stage__c"} -->
<p class="nl-stage__c"><?php echo esc_html( nori_leadership_t( 'st3_c' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-stage__t"} -->
<p class="nl-stage__t"><?php echo esc_html( nori_leadership_t( 'st3_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-stage","layout":{"type":"default"}} -->
<div class="wp-block-group nl-stage"><!-- wp:paragraph {"className":"nl-stage__c"} -->
<p class="nl-stage__c"><?php echo esc_html( nori_leadership_t( 'st4_c' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-stage__t"} -->
<p class="nl-stage__t"><?php echo esc_html( nori_leadership_t( 'st4_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-stage","layout":{"type":"default"}} -->
<div class="wp-block-group nl-stage"><!-- wp:paragraph {"className":"nl-stage__c"} -->
<p class="nl-stage__c"><?php echo esc_html( nori_leadership_t( 'st5_c' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-stage__t"} -->
<p class="nl-stage__t"><?php echo esc_html( nori_leadership_t( 'st5_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
