<?php
/**
 * Title: From the night desk: three story cards
 * Slug: kumori-layover/stories
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: Three white cards with a 20 px radius on a pale band: a 3:2 photo, date and category, title, short excerpt and a read link.
 */
?>
<!-- wp:group {"anchor":"stories","tagName":"section","className":"kl-sec kl-sec--pale kl-stories","layout":{"type":"default"}} -->
<section id="stories" class="wp-block-group kl-sec kl-sec--pale kl-stories"><!-- wp:group {"className":"kl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group kl-wrap"><!-- wp:heading {"level":2,"className":"kl-h2"} -->
<h2 class="wp-block-heading kl-h2"><?php echo esc_html( kumori_layover_t( 'story_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"kl-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kl-cards sp-stagger"><!-- wp:group {"className":"kl-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","aspectRatio":"3/2","scale":"cover","className":"kl-card__img"} -->
<figure class="wp-block-image size-full kl-card__img"><img src="<?php echo kumori_layover_img( 'p14-diverted-lobby.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p14' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kl-card__b","layout":{"type":"default"}} -->
<div class="wp-block-group kl-card__b"><!-- wp:html -->
<p class="kl-card__meta"><span><?php echo esc_html( kumori_layover_t( 'st1_d' ) ); ?></span><span><?php echo esc_html( kumori_layover_t( 'st_c' ) ); ?></span></p>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"className":"kl-card__t"} -->
<h3 class="wp-block-heading kl-card__t"><a href="<?php echo esc_url( home_url( '/the-0240-diversion/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'st1_h' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-card__x"} -->
<p class="kl-card__x"><?php echo esc_html( kumori_layover_t( 'st1_x' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-card__go"} -->
<p class="kl-card__go"><a href="<?php echo esc_url( home_url( '/the-0240-diversion/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'story_read' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","aspectRatio":"3/2","scale":"cover","className":"kl-card__img"} -->
<figure class="wp-block-image size-full kl-card__img"><img src="<?php echo kumori_layover_img( 'p15-crew-breakfast.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p15' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kl-card__b","layout":{"type":"default"}} -->
<div class="wp-block-group kl-card__b"><!-- wp:html -->
<p class="kl-card__meta"><span><?php echo esc_html( kumori_layover_t( 'st2_d' ) ); ?></span><span><?php echo esc_html( kumori_layover_t( 'st_c' ) ); ?></span></p>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"className":"kl-card__t"} -->
<h3 class="wp-block-heading kl-card__t"><a href="<?php echo esc_url( home_url( '/four-nights-for-the-check/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'st2_h' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-card__x"} -->
<p class="kl-card__x"><?php echo esc_html( kumori_layover_t( 'st2_x' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-card__go"} -->
<p class="kl-card__go"><a href="<?php echo esc_url( home_url( '/four-nights-for-the-check/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'story_read' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","aspectRatio":"3/2","scale":"cover","className":"kl-card__img"} -->
<figure class="wp-block-image size-full kl-card__img"><img src="<?php echo kumori_layover_img( 'p16-rest-day.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p16' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kl-card__b","layout":{"type":"default"}} -->
<div class="wp-block-group kl-card__b"><!-- wp:html -->
<p class="kl-card__meta"><span><?php echo esc_html( kumori_layover_t( 'st3_d' ) ); ?></span><span><?php echo esc_html( kumori_layover_t( 'st_c' ) ); ?></span></p>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"className":"kl-card__t"} -->
<h3 class="wp-block-heading kl-card__t"><a href="<?php echo esc_url( home_url( '/a-rest-day-on-floor-three/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'st3_h' ) ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-card__x"} -->
<p class="kl-card__x"><?php echo esc_html( kumori_layover_t( 'st3_x' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-card__go"} -->
<p class="kl-card__go"><a href="<?php echo esc_url( home_url( '/a-rest-day-on-floor-three/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'story_read' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
