<?php
/**
 * Title: Page: Rooms
 * Slug: arata-residences/page-rooms
 * Categories: arata-residences
 * Keywords: hotel, crew, page-rooms
 * Viewport Width: 1440
 * Inserter: no
 * Description: Rooms: a two-photo seam head with a frosted rate plate, the four room types as rows, and the room text beside a photograph.
 */
?>
<!-- wp:group {"className":"ar-seam ar-seam--page","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ar-seam ar-seam--page"><!-- wp:group {"className":"ar-seam__main sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ar-seam__main sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":""} -->
<figure class="wp-block-image size-full "><img src="<?php echo arata_residences_img( 'img-17-daysleeper.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-seam__strip","layout":{"type":"default"}} -->
<div class="wp-block-group ar-seam__strip"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":""} -->
<figure class="wp-block-image size-full "><img src="<?php echo arata_residences_img( 'img-03-twin-room.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img03' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-plate","layout":{"type":"default"}} -->
<div class="wp-block-group ar-plate"><!-- wp:paragraph {"className":"ar-plate__eyebrow"} -->
<p class="ar-plate__eyebrow"><?php echo esc_html( arata_residences_t( 'plate_rooms_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-plate__rate"} -->
<p class="ar-plate__rate"><?php echo esc_html( arata_residences_t( 'plate_rooms_rate' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-plate__sub"} -->
<p class="ar-plate__sub"><?php echo esc_html( arata_residences_t( 'plate_rooms_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-pagehead ar-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-pagehead ar-pagehead--plain"><!-- wp:group {"className":"ar-in ar-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-pagehead__in"><!-- wp:heading {"level":1,"className":"ar-h1 ar-h1--page"} -->
<h1 class="wp-block-heading ar-h1 ar-h1--page"><?php echo esc_html( arata_residences_t( 'ci_rooms_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-pagehead__lede"} -->
<p class="ar-pagehead__lede"><?php echo esc_html( arata_residences_t( 'ci_rooms_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--pale"><!-- wp:group {"className":"ar-in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'rooms_list_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ar-rows","layout":{"type":"default"}} -->
<div class="wp-block-group ar-rows"><!-- wp:group {"className":"ar-row","layout":{"type":"default"}} -->
<div class="wp-block-group ar-row"><!-- wp:paragraph {"className":"ar-row__n"} -->
<p class="ar-row__n"><?php echo esc_html( arata_residences_t( 'room1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-row__p"} -->
<p class="ar-row__p"><?php echo esc_html( arata_residences_t( 'room1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-row","layout":{"type":"default"}} -->
<div class="wp-block-group ar-row"><!-- wp:paragraph {"className":"ar-row__n"} -->
<p class="ar-row__n"><?php echo esc_html( arata_residences_t( 'room2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-row__p"} -->
<p class="ar-row__p"><?php echo esc_html( arata_residences_t( 'room2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-row","layout":{"type":"default"}} -->
<div class="wp-block-group ar-row"><!-- wp:paragraph {"className":"ar-row__n"} -->
<p class="ar-row__n"><?php echo esc_html( arata_residences_t( 'room3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-row__p"} -->
<p class="ar-row__p"><?php echo esc_html( arata_residences_t( 'room3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-row","layout":{"type":"default"}} -->
<div class="wp-block-group ar-row"><!-- wp:paragraph {"className":"ar-row__n"} -->
<p class="ar-row__n"><?php echo esc_html( arata_residences_t( 'room4_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-row__p"} -->
<p class="ar-row__p"><?php echo esc_html( arata_residences_t( 'room4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"ar-btn ar-btn--ghost"} -->
<div class="wp-block-button ar-btn ar-btn--ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo arata_residences_url( '/rates/' ); ?>"><?php echo esc_html( arata_residences_t( 'ar_to_rates' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-wide ar-split","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-split"><!-- wp:group {"className":"ar-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-08-studio.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_rooms_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rooms_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rooms_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--pale"><!-- wp:group {"className":"ar-wide ar-trow","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-trow"><!-- wp:group {"className":"ar-trow__h","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__h"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_rooms_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-trow__b","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__b"><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rooms_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rooms_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-wide ar-trow","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-trow"><!-- wp:group {"className":"ar-trow__h","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__h"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_rooms_s3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-trow__b","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__b"><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rooms_s3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rooms_s3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
