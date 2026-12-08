<?php
/**
 * Title: Front: hero and info bar
 * Slug: ajiwai-pictures/front-hero
 * Categories: ajiwai-pictures
 * Inserter: no
 * Viewport Width: 1440
 * Description: Split hero: one plate in an ink film rebate on the left with the caption track on the right, then the ink info bar.
 */
?>
<!-- wp:group {"className":"aj-hero","layout":{"type":"default"},"tagName":"section","align":"full","anchor":"top"} -->
<section id="top" class="wp-block-group alignfull aj-hero"><!-- wp:group {"className":"aj-rebate aj-rebate--hero","layout":{"type":"default"}} -->
<div class="wp-block-group aj-rebate aj-rebate--hero"><!-- wp:group {"className":"aj-plate sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group aj-plate sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo ajiwai_pictures_img( 'img-01-plate-window.webp' ); ?>" alt="<?php echo esc_attr( ajiwai_pictures_t( 'af37beb14' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"aj-frame-code"} -->
<p class="aj-frame-code"><?php echo wp_kses_post( ajiwai_pictures_t( 'kf84bee24' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-caption","layout":{"type":"default"}} -->
<div class="wp-block-group aj-caption"><!-- wp:paragraph {"className":"aj-label"} -->
<p class="aj-label"><?php echo wp_kses_post( ajiwai_pictures_t( 'k7f83a4e8' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"aj-h1"} -->
<h1 class="wp-block-heading aj-h1"><?php echo wp_kses_post( ajiwai_pictures_t( 'k3a8b47cb' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"aj-lede"} -->
<p class="aj-lede"><?php echo wp_kses_post( ajiwai_pictures_t( 'k1c3e87a8' ) ); ?><span class="aj-hide-mobile"> <?php echo wp_kses_post( ajiwai_pictures_t( 'k0795bfdc' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"aj-actions","layout":{"type":"default"}} -->
<div class="wp-block-group aj-actions"><!-- wp:buttons {"className":"aj-actions__btn"} -->
<div class="wp-block-buttons aj-actions__btn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#book"><?php echo wp_kses_post( ajiwai_pictures_t( 'k144ca5c6' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"aj-link"} -->
<p class="aj-link"><a href="#in-print"><?php echo wp_kses_post( ajiwai_pictures_t( 'kcd0f5c74' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"aj-counter"} -->
<p class="aj-counter">01 / 12</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"aj-infobar","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull aj-infobar"><!-- wp:group {"className":"aj-ib__grid","layout":{"type":"default"}} -->
<div class="wp-block-group aj-ib__grid"><!-- wp:group {"className":"aj-ib__cell","layout":{"type":"default"}} -->
<div class="wp-block-group aj-ib__cell"><!-- wp:paragraph {"className":"aj-ib__num sp-count"} -->
<p class="aj-ib__num sp-count">38</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-ib__lab"} -->
<p class="aj-ib__lab"><?php echo wp_kses_post( ajiwai_pictures_t( 'kdfd09a86' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-ib__cell","layout":{"type":"default"}} -->
<div class="wp-block-group aj-ib__cell"><!-- wp:paragraph {"className":"aj-ib__num sp-count"} -->
<p class="aj-ib__num sp-count">9</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-ib__lab"} -->
<p class="aj-ib__lab"><?php echo wp_kses_post( ajiwai_pictures_t( 'ka66b3115' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-ib__cell","layout":{"type":"default"}} -->
<div class="wp-block-group aj-ib__cell"><!-- wp:paragraph {"className":"aj-ib__num sp-count"} -->
<p class="aj-ib__num sp-count">11</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"aj-ib__lab"} -->
<p class="aj-ib__lab"><?php echo wp_kses_post( ajiwai_pictures_t( 'k3a6be9fd' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"aj-ib__cell aj-ib__cell--next","layout":{"type":"default"}} -->
<div class="wp-block-group aj-ib__cell aj-ib__cell--next"><!-- wp:paragraph {"className":"aj-ib__next"} -->
<p class="aj-ib__next"><?php echo wp_kses_post( ajiwai_pictures_t( 'k529f0de2' ) ); ?> <a href="#book"><?php echo wp_kses_post( ajiwai_pictures_t( 'kf2151b35' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
