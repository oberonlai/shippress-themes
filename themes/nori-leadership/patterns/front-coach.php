<?php
/**
 * Title: Home: the coach
 * Slug: nori-leadership/front-coach
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Home: pale panel with portrait, short biography and three facts
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"nl-sec nl-coach","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nl-sec nl-coach"><!-- wp:group {"className":"nl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap"><!-- wp:group {"className":"nl-coach__grid","layout":{"type":"default"}} -->
<div class="wp-block-group nl-coach__grid"><!-- wp:group {"className":"nl-coach__photo","layout":{"type":"default"}} -->
<div class="wp-block-group nl-coach__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nl-coach__img"} -->
<figure class="wp-block-image size-full nl-coach__img"><img src="<?php echo nori_leadership_img( 'img-08.webp' ); ?>" alt="<?php echo nori_leadership_a( 'alt_img08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-coach__r","layout":{"type":"default"}} -->
<div class="wp-block-group nl-coach__r"><!-- wp:group {"className":"nl-chips","layout":{"type":"default"}} -->
<div class="wp-block-group nl-chips"><!-- wp:paragraph {"className":"nl-chip nl-chip--pale"} -->
<p class="nl-chip nl-chip--pale"><?php echo esc_html( nori_leadership_t( 'coach_c1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-chip nl-chip--ink"} -->
<p class="nl-chip nl-chip--ink"><?php echo esc_html( nori_leadership_t( 'coach_c2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":2,"className":"nl-h2 nl-h2--solo sp-reveal sp-reveal--up nl-rise"} -->
<h2 class="wp-block-heading nl-h2 nl-h2--solo sp-reveal sp-reveal--up nl-rise"><?php echo esc_html( nori_leadership_t( 'coach_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nl-body"} -->
<p class="nl-body"><?php echo esc_html( nori_leadership_t( 'coach_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-body"} -->
<p class="nl-body"><?php echo esc_html( nori_leadership_t( 'coach_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"nl-facts","layout":{"type":"default"}} -->
<div class="wp-block-group nl-facts"><!-- wp:group {"className":"nl-fact","layout":{"type":"default"}} -->
<div class="wp-block-group nl-fact"><!-- wp:paragraph {"className":"nl-fact__l"} -->
<p class="nl-fact__l"><?php echo esc_html( nori_leadership_t( 'fact1_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-fact__v"} -->
<p class="nl-fact__v"><?php echo esc_html( nori_leadership_t( 'fact1_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-fact","layout":{"type":"default"}} -->
<div class="wp-block-group nl-fact"><!-- wp:paragraph {"className":"nl-fact__l"} -->
<p class="nl-fact__l"><?php echo esc_html( nori_leadership_t( 'fact2_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-fact__v"} -->
<p class="nl-fact__v"><?php echo esc_html( nori_leadership_t( 'fact2_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-fact","layout":{"type":"default"}} -->
<div class="wp-block-group nl-fact"><!-- wp:paragraph {"className":"nl-fact__l"} -->
<p class="nl-fact__l"><?php echo esc_html( nori_leadership_t( 'fact3_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-fact__v"} -->
<p class="nl-fact__v"><?php echo esc_html( nori_leadership_t( 'fact3_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"nl-textlink"} -->
<p class="nl-textlink"><a href="<?php echo nori_leadership_url( '/coaches/' ); ?>"><?php echo esc_html( nori_leadership_t( 'coach_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
