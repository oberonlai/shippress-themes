<?php
/**
 * Title: Page: About
 * Slug: arata-residences/page-about
 * Categories: arata-residences
 * Keywords: hotel, crew, page-about
 * Viewport Width: 1440
 * Inserter: no
 * Description: About: page head, a full-bleed night photograph with a docked frosted card, then the house story beside a sticky photograph.
 */
?>
<!-- wp:group {"className":"ar-pagehead ar-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-pagehead ar-pagehead--plain"><!-- wp:group {"className":"ar-in ar-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-pagehead__in"><!-- wp:heading {"level":1,"className":"ar-h1 ar-h1--page"} -->
<h1 class="wp-block-heading ar-h1 ar-h1--page"><?php echo esc_html( arata_residences_t( 'ci_about_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-pagehead__lede"} -->
<p class="ar-pagehead__lede"><?php echo esc_html( arata_residences_t( 'ci_about_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-bandwrap","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-bandwrap"><!-- wp:group {"className":"ar-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ar-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-band__img"} -->
<figure class="wp-block-image size-full ar-band__img"><img src="<?php echo arata_residences_img( 'img-16-exterior.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-dock","layout":{"type":"default"}} -->
<div class="wp-block-group ar-dock"><!-- wp:paragraph {"className":"ar-kicker"} -->
<p class="ar-kicker"><?php echo esc_html( arata_residences_t( 'about_dock_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ar-h2 ar-h2--dock"} -->
<h2 class="wp-block-heading ar-h2 ar-h2--dock"><?php echo esc_html( arata_residences_t( 'pg_about_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-dock__p"} -->
<p class="ar-dock__p"><?php echo esc_html( arata_residences_t( 'pg_about_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-textlink"} -->
<p class="ar-textlink"><a href="<?php echo arata_residences_url( '/team/' ); ?>"><?php echo esc_html( arata_residences_t( 'about_dock_link' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white ar-after-band","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white ar-after-band"><!-- wp:group {"className":"ar-wide ar-split ar-split--sticky","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-split ar-split--sticky"><!-- wp:group {"className":"ar-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--45"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--45"><img src="<?php echo arata_residences_img( 'img-06-corridor.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img06' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_about_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_about_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_about_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_about_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_about_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_about_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="<?php echo arata_residences_url( '/crew-bookings/' ); ?>"><?php echo esc_html( arata_residences_t( 'ar_to_bookings' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
