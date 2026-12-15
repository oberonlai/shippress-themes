<?php
/**
 * Title: Home: full-bleed photo, two-weight title, cohort cards
 * Slug: mentena-academy/front-hero
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed documentary photograph (slow parallax), the two-weight title below it with one green pill, then three cohort cards with 4:3 thumbnails.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-hero","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-hero"><!-- wp:group {"className":"ma-hero__ph sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ma-hero__ph sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ma-hero__fig"} -->
<figure class="wp-block-image size-full ma-hero__fig"><img src="<?php echo mentena_academy_img( 'p01-queue-table.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-in","layout":{"type":"default"}} -->
<div class="wp-block-group ma-in"><!-- wp:group {"className":"ma-hero__row","layout":{"type":"default"}} -->
<div class="wp-block-group ma-hero__row"><!-- wp:group {"className":"ma-hero__l","layout":{"type":"default"}} -->
<div class="wp-block-group ma-hero__l"><!-- wp:heading {"level":1,"fontSize":"huge","className":"ma-h1"} -->
<h1 class="wp-block-heading ma-h1 has-huge-font-size"><mark style="background-color:rgba(0,0,0,0)" class="ma-l1 has-inline-color has-accent-text-color"><?php echo esc_html( mentena_academy_t( 'hero_l1' ) ); ?></mark><br><strong><?php echo esc_html( mentena_academy_t( 'hero_l2' ) ); ?></strong></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-hero__r","layout":{"type":"default"}} -->
<div class="wp-block-group ma-hero__r"><!-- wp:buttons {"className":"ma-btns"} -->
<div class="wp-block-buttons ma-btns"><!-- wp:button {"className":"ma-pill ma-pill--green ma-pill--lg"} -->
<div class="wp-block-button ma-pill ma-pill--green ma-pill--lg"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( mentena_academy_t( 'hero_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"ma-hero__note"} -->
<p class="ma-hero__note"><?php echo esc_html( mentena_academy_t( 'hero_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-cards","layout":{"type":"default"}} -->
<div class="wp-block-group ma-cards"><!-- wp:group {"className":"ma-card","layout":{"type":"default"}} -->
<div class="wp-block-group ma-card"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ma-card__ph"} -->
<figure class="wp-block-image size-full ma-card__ph"><img src="<?php echo mentena_academy_img( 'p02-winter-pairing.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p02' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ma-card__t","layout":{"type":"default"}} -->
<div class="wp-block-group ma-card__t"><!-- wp:paragraph {"className":"ma-card__n"} -->
<p class="ma-card__n"><a class="ma-card__a" href="/cohorts/#winter"><?php echo esc_html( mentena_academy_t( 'card_winter_n' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-card__d"} -->
<p class="ma-card__d"><?php echo esc_html( mentena_academy_t( 'card_winter_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-card__s"} -->
<p class="ma-card__s"><?php echo esc_html( mentena_academy_t( 'card_seats' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-card","layout":{"type":"default"}} -->
<div class="wp-block-group ma-card"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ma-card__ph"} -->
<figure class="wp-block-image size-full ma-card__ph"><img src="<?php echo mentena_academy_img( 'p03-spring-wall.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p03' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ma-card__t","layout":{"type":"default"}} -->
<div class="wp-block-group ma-card__t"><!-- wp:paragraph {"className":"ma-card__n"} -->
<p class="ma-card__n"><a class="ma-card__a" href="/cohorts/#spring"><?php echo esc_html( mentena_academy_t( 'card_spring_n' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-card__d"} -->
<p class="ma-card__d"><?php echo esc_html( mentena_academy_t( 'card_spring_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-card__s"} -->
<p class="ma-card__s"><?php echo esc_html( mentena_academy_t( 'card_seats' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ma-card","layout":{"type":"default"}} -->
<div class="wp-block-group ma-card"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ma-card__ph"} -->
<figure class="wp-block-image size-full ma-card__ph"><img src="<?php echo mentena_academy_img( 'p04-autumn-standing.webp' ); ?>" alt="<?php echo mentena_academy_a( 'alt_p04' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ma-card__t","layout":{"type":"default"}} -->
<div class="wp-block-group ma-card__t"><!-- wp:paragraph {"className":"ma-card__n"} -->
<p class="ma-card__n"><a class="ma-card__a" href="/cohorts/#autumn"><?php echo esc_html( mentena_academy_t( 'card_autumn_n' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-card__d"} -->
<p class="ma-card__d"><?php echo esc_html( mentena_academy_t( 'card_autumn_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ma-card__s"} -->
<p class="ma-card__s"><?php echo esc_html( mentena_academy_t( 'card_seats' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
