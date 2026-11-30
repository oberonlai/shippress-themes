<?php
/**
 * Title: Home: full-bleed dawn photograph, title below, timeline
 * Slug: ukifune-hotel/hero
 * Categories: ukifune-hotel
 * Viewport Width: 1440
 * Description: Full-bleed parallax photograph with no text on it, the title and a short lede beneath it, and a six-point night-to-morning timeline.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"uk-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull uk-hero"><!-- wp:group {"align":"full","className":"uk-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull uk-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo ukifune_hotel_img( 'p01-dawn-deck.webp' ); ?>" alt="<?php echo esc_attr( ukifune_hotel_t( 'alt_p01' ) ); ?>"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group uk-hero__text"><!-- wp:group {"className":"uk-hero__h","layout":{"type":"default"}} -->
<div class="wp-block-group uk-hero__h"><!-- wp:heading {"level":1,"className":"uk-h1"} -->
<h1 class="wp-block-heading uk-h1"><?php echo esc_html( ukifune_hotel_t( 'hero_h' ) ); ?></h1>
<!-- /wp:heading -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-hero__side","layout":{"type":"default"}} -->
<div class="wp-block-group uk-hero__side"><!-- wp:paragraph {"className":"uk-eyebrow"} -->
<p class="uk-eyebrow"><?php echo esc_html( ukifune_hotel_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"uk-lede"} -->
<p class="uk-lede"><?php echo esc_html( ukifune_hotel_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"uk-more"} -->
<p class="uk-more"><a href="<?php echo esc_url( home_url( '/the-boats/' ) ); ?>"><?php echo esc_html( ukifune_hotel_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"uk-hero__tl","layout":{"type":"default"}} -->
<div class="wp-block-group uk-hero__tl"><!-- wp:html -->
<ol class="uk-timeline" aria-label="<?php echo esc_attr( ukifune_hotel_t( 'tl_label' ) ); ?>"><li class="uk-timeline__li"><span class="uk-timeline__tick"></span><time class="uk-timeline__t"><?php echo esc_html( ukifune_hotel_t( 'tl1_t' ) ); ?></time><span class="uk-timeline__l"><?php echo esc_html( ukifune_hotel_t( 'tl1_l' ) ); ?></span></li><li class="uk-timeline__li"><span class="uk-timeline__tick"></span><time class="uk-timeline__t"><?php echo esc_html( ukifune_hotel_t( 'tl2_t' ) ); ?></time><span class="uk-timeline__l"><?php echo esc_html( ukifune_hotel_t( 'tl2_l' ) ); ?></span></li><li class="uk-timeline__li"><span class="uk-timeline__tick"></span><time class="uk-timeline__t"><?php echo esc_html( ukifune_hotel_t( 'tl3_t' ) ); ?></time><span class="uk-timeline__l"><?php echo esc_html( ukifune_hotel_t( 'tl3_l' ) ); ?></span></li><li class="uk-timeline__li is-first-light"><span class="uk-timeline__tick"></span><time class="uk-timeline__t"><?php echo esc_html( ukifune_hotel_t( 'tl4_t' ) ); ?></time><span class="uk-timeline__l"><?php echo esc_html( ukifune_hotel_t( 'tl4_l' ) ); ?></span></li><li class="uk-timeline__li"><span class="uk-timeline__tick"></span><time class="uk-timeline__t"><?php echo esc_html( ukifune_hotel_t( 'tl5_t' ) ); ?></time><span class="uk-timeline__l"><?php echo esc_html( ukifune_hotel_t( 'tl5_l' ) ); ?></span></li><li class="uk-timeline__li"><span class="uk-timeline__tick"></span><time class="uk-timeline__t"><?php echo esc_html( ukifune_hotel_t( 'tl6_t' ) ); ?></time><span class="uk-timeline__l"><?php echo esc_html( ukifune_hotel_t( 'tl6_l' ) ); ?></span></li></ol>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
