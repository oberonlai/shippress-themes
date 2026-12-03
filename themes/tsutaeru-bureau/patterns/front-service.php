<?php
/**
 * Title: Home: SERVICE opener and three white cards with red bars
 * Slug: tsutaeru-bureau/front-service
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Full-bleed ink opener, an intro line, and three white service cards on stone with a flush photo and a solid red plus bar.
 */
?>
<!-- wp:group {"className":"tb-service","tagName":"section","align":"full","anchor":"service","layout":{"type":"default"}} -->
<section id="service" class="wp-block-group alignfull tb-service">
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":2,"className":"tb-opener__t"} -->
<h2 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'svc_title' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'svc_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-service__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-service__in tb-in">
<!-- wp:paragraph {"className":"tb-lede"} -->
<p class="tb-lede"><?php echo esc_html( tsutaeru_bureau_t( 'svc_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tb-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cards sp-stagger">
<!-- wp:group {"className":"tb-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card sp-reveal sp-reveal--up">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tb-card__img"} -->
<figure class="wp-block-image size-full tb-card__img"><img src="<?php echo tsutaeru_bureau_img( 'h04-boards.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h04' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card__body">
<!-- wp:heading {"level":3,"className":"tb-card__h"} -->
<h3 class="wp-block-heading tb-card__h"><?php echo esc_html( tsutaeru_bureau_t( 'svc1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-card__p"} -->
<p class="tb-card__p"><?php echo esc_html( tsutaeru_bureau_t( 'svc1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-card__from"} -->
<p class="tb-card__from"><?php echo esc_html( tsutaeru_bureau_t( 'svc1_from' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/fees/#fee-4' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'svc1_bar' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card sp-reveal sp-reveal--up">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tb-card__img"} -->
<figure class="wp-block-image size-full tb-card__img"><img src="<?php echo tsutaeru_bureau_img( 'h05-writers.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h05' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card__body">
<!-- wp:heading {"level":3,"className":"tb-card__h"} -->
<h3 class="wp-block-heading tb-card__h"><?php echo esc_html( tsutaeru_bureau_t( 'svc2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-card__p"} -->
<p class="tb-card__p"><?php echo esc_html( tsutaeru_bureau_t( 'svc2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-card__from"} -->
<p class="tb-card__from"><?php echo esc_html( tsutaeru_bureau_t( 'svc2_from' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/fees/#fee-5' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'svc2_bar' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card sp-reveal sp-reveal--up">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tb-card__img"} -->
<figure class="wp-block-image size-full tb-card__img"><img src="<?php echo tsutaeru_bureau_img( 'h06-engineer.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h06' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card__body">
<!-- wp:heading {"level":3,"className":"tb-card__h"} -->
<h3 class="wp-block-heading tb-card__h"><?php echo esc_html( tsutaeru_bureau_t( 'svc3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-card__p"} -->
<p class="tb-card__p"><?php echo esc_html( tsutaeru_bureau_t( 'svc3_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-card__from"} -->
<p class="tb-card__from"><?php echo esc_html( tsutaeru_bureau_t( 'svc3_from' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/fees/#fee-2' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'svc3_bar' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
