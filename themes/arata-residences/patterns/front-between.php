<?php
/**
 * Title: Home: between shifts, sticky photo beside the story
 * Slug: arata-residences/front-between
 * Categories: arata-residences
 * Keywords: hotel, crew, story, sticky
 * Viewport Width: 1440
 * Description: On white, a tall corridor photograph stays pinned on the left while three narrative paragraphs with run-in headings scroll on the right.
 */
?>
<!-- wp:group {"className":"ar-between","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-between"><!-- wp:group {"className":"ar-wide ar-between__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-between__grid"><!-- wp:group {"className":"ar-between__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-between__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--45"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--45"><img src="<?php echo arata_residences_img( 'img-06-corridor.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img06' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-between__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-between__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'between_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:heading {"level":3,"className":"ar-h3"} -->
<h3 class="wp-block-heading ar-h3"><?php echo esc_html( arata_residences_t( 'between_h1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'between_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ar-h3"} -->
<h3 class="wp-block-heading ar-h3"><?php echo esc_html( arata_residences_t( 'between_h2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'between_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ar-h3"} -->
<h3 class="wp-block-heading ar-h3"><?php echo esc_html( arata_residences_t( 'between_h3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'between_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
