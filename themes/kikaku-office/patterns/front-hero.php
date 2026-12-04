<?php
/**
 * Title: Home: diagonal photo window over an emerald field, title below, card row
 * Slug: kikaku-office/front-hero
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Description: Full-width documentary photo window with a diagonal seam over a flat emerald field, the heavy ink title and lead below the photo, and three white outcome cards across the field edge.
 */
?>
<!-- wp:group {"className":"kk-hero","tagName":"section","anchor":"top","align":"full","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull kk-hero"><!-- wp:group {"className":"kk-hero__window","layout":{"type":"default"}} -->
<div class="wp-block-group kk-hero__window"><!-- wp:html -->
<div class="kk-wipe" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"kk-open","layout":{"type":"default"}} -->
<div class="wp-block-group kk-open"><!-- wp:group {"className":"sp-parallax kk-par-8","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax kk-par-8"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kikaku_office_img( 'k1-launch-board.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_k1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-hero__body","layout":{"type":"default"}} -->
<div class="wp-block-group kk-hero__body"><!-- wp:group {"className":"kk-hero__l","layout":{"type":"default"}} -->
<div class="wp-block-group kk-hero__l"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kikaku_office_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kk-h1"} -->
<h1 class="wp-block-heading kk-h1"><?php echo esc_html( kikaku_office_t( 'hero_h1a' ) ); ?><br><?php echo esc_html( kikaku_office_t( 'hero_h1b1' ) ); ?> <span class="kk-u"><?php echo esc_html( kikaku_office_t( 'hero_h1b2' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-hero__r","layout":{"type":"default"}} -->
<div class="wp-block-group kk-hero__r"><!-- wp:paragraph {"className":"kk-lead"} -->
<p class="kk-lead"><?php echo esc_html( kikaku_office_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"kk-hero__act","layout":{"type":"default"}} -->
<div class="wp-block-group kk-hero__act"><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-sq kk-sq--c kk-sq--cal"} -->
<div class="wp-block-button kk-sq kk-sq--c kk-sq--cal"><a class="wp-block-button__link wp-element-button" href="<?php echo kikaku_office_url( '/working-session/' ); ?>"><?php echo esc_html( kikaku_office_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"kk-link"} -->
<p class="kk-link"><a href="<?php echo kikaku_office_url( '/about/' ); ?>"><?php echo esc_html( kikaku_office_t( 'hero_story' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-hero__cards","layout":{"type":"default"}} -->
<div class="wp-block-group kk-hero__cards"><!-- wp:group {"className":"kk-card","layout":{"type":"default"}} -->
<div class="wp-block-group kk-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-card__img"} -->
<figure class="wp-block-image size-full kk-card__img"><img src="<?php echo kikaku_office_img( 'h1-card.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_h1' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kk-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kk-card__txt"><!-- wp:paragraph {"className":"kk-card__l"} -->
<p class="kk-card__l"><?php echo esc_html( kikaku_office_t( 'c1_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kk-card__h"} -->
<h3 class="wp-block-heading kk-card__h"><?php echo esc_html( kikaku_office_t( 'c1_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-card__p"} -->
<p class="kk-card__p"><?php echo esc_html( kikaku_office_t( 'c1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-card","layout":{"type":"default"}} -->
<div class="wp-block-group kk-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-card__img"} -->
<figure class="wp-block-image size-full kk-card__img"><img src="<?php echo kikaku_office_img( 'h2-board.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_h2' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kk-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kk-card__txt"><!-- wp:paragraph {"className":"kk-card__l"} -->
<p class="kk-card__l"><?php echo esc_html( kikaku_office_t( 'c2_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kk-card__h"} -->
<h3 class="wp-block-heading kk-card__h"><?php echo esc_html( kikaku_office_t( 'c2_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-card__p"} -->
<p class="kk-card__p"><?php echo esc_html( kikaku_office_t( 'c2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-card","layout":{"type":"default"}} -->
<div class="wp-block-group kk-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-card__img"} -->
<figure class="wp-block-image size-full kk-card__img"><img src="<?php echo kikaku_office_img( 'h3-whiteboard.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_h3' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"kk-card__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kk-card__txt"><!-- wp:paragraph {"className":"kk-card__l"} -->
<p class="kk-card__l"><?php echo esc_html( kikaku_office_t( 'c3_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kk-card__h"} -->
<h3 class="wp-block-heading kk-card__h"><?php echo esc_html( kikaku_office_t( 'c3_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-card__p"} -->
<p class="kk-card__p"><?php echo esc_html( kikaku_office_t( 'c3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
