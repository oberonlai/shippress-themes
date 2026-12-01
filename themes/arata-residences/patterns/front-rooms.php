<?php
/**
 * Title: Home: rooms as list rows beside a photograph
 * Slug: arata-residences/front-rooms
 * Categories: arata-residences
 * Keywords: hotel, rooms, rates
 * Viewport Width: 1440
 * Description: On cool pale, a studio photograph on the left and four room types as ruled rows with the night price right-aligned, then one line about crew runs.
 */
?>
<!-- wp:group {"className":"ar-rooms","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section id="rooms" class="wp-block-group alignfull ar-rooms"><!-- wp:group {"className":"ar-wide ar-rooms__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-rooms__grid"><!-- wp:group {"className":"ar-rooms__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-rooms__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-08-studio.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-rooms__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-rooms__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'rooms_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-intro"} -->
<p class="ar-intro"><?php echo esc_html( arata_residences_t( 'rooms_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ar-rows","layout":{"type":"default"}} -->
<div class="wp-block-group ar-rows">
<!-- wp:group {"className":"ar-row","layout":{"type":"default"}} -->
<div class="wp-block-group ar-row"><!-- wp:paragraph {"className":"ar-row__n"} -->
<p class="ar-row__n"><?php echo esc_html( arata_residences_t( 'room1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-row__p"} -->
<p class="ar-row__p"><?php echo esc_html( arata_residences_t( 'room1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-row","layout":{"type":"default"}} -->
<div class="wp-block-group ar-row"><!-- wp:paragraph {"className":"ar-row__n"} -->
<p class="ar-row__n"><?php echo esc_html( arata_residences_t( 'room2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-row__p"} -->
<p class="ar-row__p"><?php echo esc_html( arata_residences_t( 'room2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-row","layout":{"type":"default"}} -->
<div class="wp-block-group ar-row"><!-- wp:paragraph {"className":"ar-row__n"} -->
<p class="ar-row__n"><?php echo esc_html( arata_residences_t( 'room3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-row__p"} -->
<p class="ar-row__p"><?php echo esc_html( arata_residences_t( 'room3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-row","layout":{"type":"default"}} -->
<div class="wp-block-group ar-row"><!-- wp:paragraph {"className":"ar-row__n"} -->
<p class="ar-row__n"><?php echo esc_html( arata_residences_t( 'room4_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-row__p"} -->
<p class="ar-row__p"><?php echo esc_html( arata_residences_t( 'room4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --><!-- wp:paragraph {"className":"ar-note"} -->
<p class="ar-note"><?php echo esc_html( arata_residences_t( 'rooms_foot' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
