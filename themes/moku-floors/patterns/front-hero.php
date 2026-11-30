<?php
/**
 * Title: Front: hero
 * Slug: moku-floors/front-hero
 * Categories: moku-floors
 * Keywords: flooring, showroom
 * Viewport Width: 1440
 * Inserter: no
 * Description: Solid white panel with the headline and board cards beside a tall photograph, then the info bar.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mk-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mk-hero"><!-- wp:group {"className":"mk-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group mk-hero__panel"><!-- wp:paragraph {"className":"mk-eyebrow"} -->
<p class="mk-eyebrow"><?php echo esc_html( moku_floors_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"mk-h1"} -->
<h1 class="wp-block-heading mk-h1"><?php echo moku_floors_lines( 'hero_h' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"mk-lede"} -->
<p class="mk-lede"><?php echo esc_html( moku_floors_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"mk-cards","layout":{"type":"default"},"metadata":{"name":"Board cards"}} -->
<div class="wp-block-group mk-cards"><!-- wp:html -->
<a class="mk-card is-active" data-board="oak" href="<?php echo moku_floors_url( '/species/#oak' ); ?>"><img src="<?php echo moku_floors_img( 'p03.webp' ); ?>" alt="<?php echo moku_floors_a( 'alt_p03' ); ?>" width="204" height="82" loading="eager"/><span class="mk-card__n"><?php echo esc_html( moku_floors_t( 'card_oak' ) ); ?></span><span class="mk-card__s"><?php echo esc_html( moku_floors_t( 'card_oak_s' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:html -->
<a class="mk-card" data-board="ash" href="<?php echo moku_floors_url( '/species/#ash' ); ?>"><img src="<?php echo moku_floors_img( 'p04.webp' ); ?>" alt="<?php echo moku_floors_a( 'alt_p04' ); ?>" width="204" height="82" loading="eager"/><span class="mk-card__n"><?php echo esc_html( moku_floors_t( 'card_ash' ) ); ?></span><span class="mk-card__s"><?php echo esc_html( moku_floors_t( 'card_ash_s' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:html -->
<a class="mk-card" data-board="walnut" href="<?php echo moku_floors_url( '/species/#walnut' ); ?>"><img src="<?php echo moku_floors_img( 'p05.webp' ); ?>" alt="<?php echo moku_floors_a( 'alt_p05' ); ?>" width="204" height="82" loading="eager"/><span class="mk-card__n"><?php echo esc_html( moku_floors_t( 'card_walnut' ) ); ?></span><span class="mk-card__s"><?php echo esc_html( moku_floors_t( 'card_walnut_s' ) ); ?></span></a>
<!-- /wp:html -->
<!-- wp:html -->
<a class="mk-card" data-board="larch" href="<?php echo moku_floors_url( '/species/#larch' ); ?>"><img src="<?php echo moku_floors_img( 'p06.webp' ); ?>" alt="<?php echo moku_floors_a( 'alt_p06' ); ?>" width="204" height="82" loading="eager"/><span class="mk-card__n"><?php echo esc_html( moku_floors_t( 'card_larch' ) ); ?></span><span class="mk-card__s"><?php echo esc_html( moku_floors_t( 'card_larch_s' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="mk-cards__nav"><button type="button" class="mk-arrow mk-arrow--prev" aria-label="<?php echo moku_floors_a( 'hero_prev' ); ?>"><svg viewBox="0 0 8 14" width="8" height="14" aria-hidden="true" focusable="false"><path d="M7 1L1 7l6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></button><span class="mk-dots"><button type="button" class="mk-dot is-active" data-board="oak" aria-label="<?php echo moku_floors_a( 'card_oak' ); ?>" aria-pressed="true"></button><button type="button" class="mk-dot" data-board="ash" aria-label="<?php echo moku_floors_a( 'card_ash' ); ?>" aria-pressed="false"></button><button type="button" class="mk-dot" data-board="walnut" aria-label="<?php echo moku_floors_a( 'card_walnut' ); ?>" aria-pressed="false"></button><button type="button" class="mk-dot" data-board="larch" aria-label="<?php echo moku_floors_a( 'card_larch' ); ?>" aria-pressed="false"></button></span><button type="button" class="mk-arrow mk-arrow--next" aria-label="<?php echo moku_floors_a( 'hero_next' ); ?>"><svg viewBox="0 0 8 14" width="8" height="14" aria-hidden="true" focusable="false"><path d="M1 1l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"/></svg></button></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group mk-hero__photo sp-parallax"><!-- wp:group {"className":"mk-hero__stills sp-parallax__layer","layout":{"type":"default"}} -->
<div class="wp-block-group mk-hero__stills sp-parallax__layer"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mk-hero__img mk-hero__img--a"} -->
<figure class="wp-block-image size-full mk-hero__img mk-hero__img--a"><img src="<?php echo moku_floors_img( 'p01.webp' ); ?>" alt="<?php echo moku_floors_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:html -->
<div class="mk-hero__img mk-hero__img--b" role="img" aria-label="<?php echo moku_floors_a( 'alt_p02' ); ?>" style="background-image:url(<?php echo moku_floors_img( 'p02.webp' ); ?>)"></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"mk-infobar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mk-infobar"><!-- wp:group {"className":"mk-infobar__in","layout":{"type":"default"}} -->
<div class="wp-block-group mk-infobar__in"><!-- wp:group {"className":"mk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group mk-info__cell"><!-- wp:paragraph {"className":"mk-info__l"} -->
<p class="mk-info__l"><?php echo esc_html( moku_floors_t( 'info_open_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-info__v"} -->
<p class="mk-info__v"><?php echo esc_html( moku_floors_t( 'info_open_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group mk-info__cell"><!-- wp:paragraph {"className":"mk-info__l"} -->
<p class="mk-info__l"><?php echo esc_html( moku_floors_t( 'info_show_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-info__v"} -->
<p class="mk-info__v"><?php echo esc_html( moku_floors_t( 'info_show_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group mk-info__cell"><!-- wp:paragraph {"className":"mk-info__l"} -->
<p class="mk-info__l"><?php echo esc_html( moku_floors_t( 'info_day_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-info__v"} -->
<p class="mk-info__v"><?php echo esc_html( moku_floors_t( 'info_day_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"mk-info__cell","layout":{"type":"default"}} -->
<div class="wp-block-group mk-info__cell"><!-- wp:paragraph {"className":"mk-info__l"} -->
<p class="mk-info__l"><?php echo esc_html( moku_floors_t( 'info_call_l' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"mk-info__v"} -->
<p class="mk-info__v"><?php echo esc_html( moku_floors_t( 'info_call_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
