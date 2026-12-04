<?php
/**
 * Title: Front: graduates' talks
 * Slug: koeage-academy/front-talks
 * Categories: koeage-academy
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Centred heading, one featured story with a wide photograph and two paragraphs, then two 525 px captioned story cards.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-talks","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-talks"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:heading {"level":2,"className":"ka-h2"} -->
<h2 class="wp-block-heading ka-h2"><?php echo esc_html( koeage_academy_t( 'talks_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ka-feature","layout":{"type":"default"}} -->
<div class="wp-block-group ka-feature"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ka-feature__img"} -->
<figure class="wp-block-image size-full ka-feature__img"><img src="<?php echo koeage_academy_img( 'g1.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_g1' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ka-feature__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ka-feature__tx"><!-- wp:paragraph {"className":"ka-eyebrow"} -->
<p class="ka-eyebrow"><?php echo esc_html( koeage_academy_t( 'talks_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ka-feature__h"} -->
<h3 class="wp-block-heading ka-feature__h"><?php echo esc_html( koeage_academy_t( 'talks_mei_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'talks_mei_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'talks_mei_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cards sp-stagger"><!-- wp:group {"className":"ka-card2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ka-card2 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ka-card2__img"} -->
<figure class="wp-block-image size-full ka-card2__img"><img src="<?php echo koeage_academy_img( 'g2.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_g2' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ka-card2__cap"} -->
<p class="ka-card2__cap"><strong><?php echo esc_html( koeage_academy_t( 'talks_jonas_n' ) ); ?></strong> <?php echo esc_html( koeage_academy_t( 'talks_jonas_p' ) ); ?> <a href="<?php echo koeage_academy_url( '/talks/' ); ?>"><?php echo esc_html( koeage_academy_t( 'talks_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-card2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ka-card2 sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ka-card2__img"} -->
<figure class="wp-block-image size-full ka-card2__img"><img src="<?php echo koeage_academy_img( 'g3.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_g3' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ka-card2__cap"} -->
<p class="ka-card2__cap"><strong><?php echo esc_html( koeage_academy_t( 'talks_adaeze_n' ) ); ?></strong> <?php echo esc_html( koeage_academy_t( 'talks_adaeze_p' ) ); ?> <a href="<?php echo koeage_academy_url( '/talks/' ); ?>"><?php echo esc_html( koeage_academy_t( 'talks_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
