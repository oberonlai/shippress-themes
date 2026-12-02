<?php
/**
 * Title: Home: three hanging-badge track cards
 * Slug: miru-academy/front-tracks
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Home: three hanging-badge track cards
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec mi-tracks","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec mi-tracks"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:group {"className":"mi-intro","layout":{"type":"default"}} -->
<div class="wp-block-group mi-intro"><!-- wp:group {"className":"mi-intro__l","layout":{"type":"default"}} -->
<div class="wp-block-group mi-intro__l"><!-- wp:heading {"className":"mi-h2"} -->
<h2 class="wp-block-heading mi-h2"><?php echo esc_html( miru_academy_t( 'tracks_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'tracks_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-intro__r","layout":{"type":"default"}} -->
<div class="wp-block-group mi-intro__r"><!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'tracks_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo miru_academy_url( '/tracks/' ); ?>"><?php echo esc_html( miru_academy_t( 'tracks_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mi-cards sp-stagger"><!-- wp:group {"className":"mi-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-badge"} -->
<p class="mi-badge"><?php echo esc_html( miru_academy_t( 'card_core_badge' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-card__head mi-card__head--cobalt","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card__head mi-card__head--cobalt"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mi-card__img"} -->
<figure class="wp-block-image size-full mi-card__img"><img src="<?php echo miru_academy_img( 'img-03.webp' ); ?>" alt="<?php echo miru_academy_a( 'alt_img03' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"mi-card__t"} -->
<h3 class="wp-block-heading mi-card__t"><?php echo esc_html( miru_academy_t( 'card_core_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card__body"><!-- wp:paragraph {"className":"mi-card__d"} -->
<p class="mi-card__d"><?php echo esc_html( miru_academy_t( 'card_core_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-card__price"} -->
<p class="mi-card__price"><?php echo esc_html( miru_academy_t( 'card_core_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-textlink"} -->
<p class="mi-textlink"><a href="<?php echo miru_academy_url( '/tracks/' ); ?>"><?php echo esc_html( miru_academy_t( 'trk_link_core' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-badge"} -->
<p class="mi-badge"><?php echo esc_html( miru_academy_t( 'card_evening_badge' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-card__head mi-card__head--azure","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card__head mi-card__head--azure"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mi-card__img"} -->
<figure class="wp-block-image size-full mi-card__img"><img src="<?php echo miru_academy_img( 'img-04.webp' ); ?>" alt="<?php echo miru_academy_a( 'alt_img04' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"mi-card__t"} -->
<h3 class="wp-block-heading mi-card__t"><?php echo esc_html( miru_academy_t( 'card_evening_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card__body"><!-- wp:paragraph {"className":"mi-card__d"} -->
<p class="mi-card__d"><?php echo esc_html( miru_academy_t( 'card_evening_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-card__price"} -->
<p class="mi-card__price"><?php echo esc_html( miru_academy_t( 'card_evening_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-textlink"} -->
<p class="mi-textlink"><a href="<?php echo miru_academy_url( '/tracks/' ); ?>"><?php echo esc_html( miru_academy_t( 'trk_link_evening' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-badge"} -->
<p class="mi-badge"><?php echo esc_html( miru_academy_t( 'card_team_badge' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"mi-card__head mi-card__head--navy","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card__head mi-card__head--navy"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mi-card__img"} -->
<figure class="wp-block-image size-full mi-card__img"><img src="<?php echo miru_academy_img( 'img-05.webp' ); ?>" alt="<?php echo miru_academy_a( 'alt_img05' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"mi-card__t"} -->
<h3 class="wp-block-heading mi-card__t"><?php echo esc_html( miru_academy_t( 'card_team_t' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group mi-card__body"><!-- wp:paragraph {"className":"mi-card__d"} -->
<p class="mi-card__d"><?php echo esc_html( miru_academy_t( 'card_team_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-card__price"} -->
<p class="mi-card__price"><?php echo esc_html( miru_academy_t( 'card_team_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"mi-textlink"} -->
<p class="mi-textlink"><a href="<?php echo miru_academy_url( '/tracks/' ); ?>"><?php echo esc_html( miru_academy_t( 'trk_link_team' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
