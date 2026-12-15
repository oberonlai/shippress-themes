<?php
/**
 * Title: Home: poster-wall hero with booking bar
 * Slug: kukan-studio/front-hero
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Product-grid hero: solid violet studio panel plus four photo cells under violet shutters, and the booking bar across the foot.
 */
?>
<!-- wp:group {"align":"full","className":"kk-hero","anchor":"top","layout":{"type":"default"}} -->
<div id="top" class="wp-block-group alignfull kk-hero"><!-- wp:group {"className":"kk-grid","layout":{"type":"default"}} -->
<div class="wp-block-group kk-grid"><!-- wp:group {"className":"kk-cell kk-panel","layout":{"type":"default"}} -->
<div class="wp-block-group kk-cell kk-panel"><!-- wp:group {"className":"kk-panel__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-panel__in"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kukan_studio_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kk-h1"} -->
<h1 class="wp-block-heading kk-h1"><?php echo esc_html( kukan_studio_t( 'hero_h1a' ) ); ?><br><?php echo esc_html( kukan_studio_t( 'hero_h1b' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-lead"} -->
<p class="kk-lead"><?php echo esc_html( kukan_studio_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-panel__link"} -->
<p class="kk-panel__link"><a href="/#walk"><?php echo esc_html( kukan_studio_t( 'hero_link' ) ); ?> ↓</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-cell kk-cell--c1b kk-s0","layout":{"type":"default"}} -->
<div class="wp-block-group kk-cell kk-cell--c1b kk-s0"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-cell__img"} -->
<figure class="wp-block-image size-full kk-cell__img"><img src="<?php echo kukan_studio_img( 'hero-floor-plan.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'chip_03' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-cell kk-cell--c2 kk-s1 sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kk-cell kk-cell--c2 kk-s1 sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-cell__img"} -->
<figure class="wp-block-image size-full kk-cell__img"><img src="<?php echo kukan_studio_img( 'hero-fascia.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'chip_01' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-cell kk-cell--c3a kk-s2","layout":{"type":"default"}} -->
<div class="wp-block-group kk-cell kk-cell--c3a kk-s2"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-cell__img"} -->
<figure class="wp-block-image size-full kk-cell__img"><img src="<?php echo kukan_studio_img( 'hero-fitting-corridor.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'chip_04' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-cell kk-cell--c3b kk-s3","layout":{"type":"default"}} -->
<div class="wp-block-group kk-cell kk-cell--c3b kk-s3"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-cell__img"} -->
<figure class="wp-block-image size-full kk-cell__img"><img src="<?php echo kukan_studio_img( 'hero-shelf-bay.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"kk-chip"} -->
<p class="kk-chip"><?php echo esc_html( kukan_studio_t( 'chip_02' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"align":"full","className":"kk-bar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-bar"><!-- wp:group {"className":"kk-in kk-bar__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-bar__in"><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-bar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-bar__c"><!-- wp:paragraph {"className":"kk-bar__l"} -->
<p class="kk-bar__l"><?php echo esc_html( kukan_studio_t( 'bar_l3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-bar__v"} -->
<p class="kk-bar__v"><?php echo esc_html( kukan_studio_t( 'bar_v3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-btn kk-btn--acid"} -->
<div class="wp-block-button kk-btn kk-btn--acid"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( kukan_studio_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
