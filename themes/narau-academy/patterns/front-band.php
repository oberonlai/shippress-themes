<?php
/**
 * Title: Front: full-width parallax band
 * Slug: narau-academy/front-band
 * Categories: narau-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: A full-bleed studio photograph in slow parallax with a white rounded caption card at the bottom left.
 */
?>
<!-- wp:group {"className":"na-band sp-parallax","layout":{"type":"default"},"tagName":"section","align":"full","anchor":"studio"} -->
<section id="studio" class="wp-block-group alignfull na-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"na-band__img"} -->
<figure class="wp-block-image size-full na-band__img"><img src="<?php echo narau_academy_img( 'img-13.webp' ); ?>" alt="<?php echo esc_attr( narau_academy_t( 'a6a9de5ec' ) ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"na-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group na-band__in"><!-- wp:group {"className":"na-card","layout":{"type":"default"}} -->
<div class="wp-block-group na-card"><!-- wp:heading {"level":2,"className":"na-card__h"} -->
<h2 class="wp-block-heading na-card__h"><?php echo wp_kses_post( narau_academy_t( 'kdfb3208b' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"na-card__p"} -->
<p class="na-card__p"><?php echo wp_kses_post( narau_academy_t( 'k5af321b4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"na-textlink-wrap"} -->
<div class="wp-block-buttons na-textlink-wrap"><!-- wp:button {"className":"na-textlink"} -->
<div class="wp-block-button na-textlink"><a class="wp-block-button__link wp-element-button" href="/stories/"><?php echo wp_kses_post( narau_academy_t( 'k1033da5e' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
