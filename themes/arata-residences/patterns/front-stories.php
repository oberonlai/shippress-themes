<?php
/**
 * Title: Home: crew stories, three photo columns
 * Slug: arata-residences/front-stories
 * Categories: arata-residences
 * Keywords: hotel, crew, stories
 * Viewport Width: 1440
 * Description: On white, a heading with a link at the right and three columns, each a photograph, a kicker with crew and weeks, a serif title and two lines.
 */
?>
<!-- wp:group {"className":"ar-stories","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-stories"><!-- wp:group {"className":"ar-wide","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide"><!-- wp:group {"className":"ar-stories__head","layout":{"type":"default"}} -->
<div class="wp-block-group ar-stories__head"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'stories_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-textlink"} -->
<p class="ar-textlink"><a href="<?php echo arata_residences_url( '/news/' ); ?>"><?php echo esc_html( arata_residences_t( 'stories_link' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-stories__cols sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ar-stories__cols sp-stagger">
<!-- wp:group {"className":"ar-story sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-story sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-10-dawn-walk.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img10' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-kicker"} -->
<p class="ar-kicker"><?php echo esc_html( arata_residences_t( 'st1_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ar-h3"} -->
<h3 class="wp-block-heading ar-h3"><?php echo esc_html( arata_residences_t( 'st1_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-card__copy ar-story__p"} -->
<p class="ar-card__copy ar-story__p"><?php echo esc_html( arata_residences_t( 'st1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-story sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-story sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-11-locker.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img11' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-kicker"} -->
<p class="ar-kicker"><?php echo esc_html( arata_residences_t( 'st2_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ar-h3"} -->
<h3 class="wp-block-heading ar-h3"><?php echo esc_html( arata_residences_t( 'st2_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-card__copy ar-story__p"} -->
<p class="ar-card__copy ar-story__p"><?php echo esc_html( arata_residences_t( 'st2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-story sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-story sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-12-vans.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img12' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-kicker"} -->
<p class="ar-kicker"><?php echo esc_html( arata_residences_t( 'st3_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ar-h3"} -->
<h3 class="wp-block-heading ar-h3"><?php echo esc_html( arata_residences_t( 'st3_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-card__copy ar-story__p"} -->
<p class="ar-card__copy ar-story__p"><?php echo esc_html( arata_residences_t( 'st3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
