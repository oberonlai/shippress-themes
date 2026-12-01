<?php
/**
 * Title: Home: night site band with a docked frosted card
 * Slug: arata-residences/front-includes
 * Categories: arata-residences
 * Keywords: hotel, crew, inclusions, band, parallax
 * Viewport Width: 1440
 * Description: A full-bleed night photograph that drifts slowly against the page, with a frosted white card docked at the lower left that overlaps the band's bottom edge and lists what the weekly rate includes.
 */
?>
<!-- wp:group {"className":"ar-bandwrap","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section id="rate-includes" class="wp-block-group alignfull ar-bandwrap"><!-- wp:group {"className":"ar-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ar-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-band__img"} -->
<figure class="wp-block-image size-full ar-band__img"><img src="<?php echo arata_residences_img( 'img-07-site-night.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img07' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-dock","layout":{"type":"default"}} -->
<div class="wp-block-group ar-dock"><!-- wp:heading {"level":2,"className":"ar-h2 ar-h2--dock"} -->
<h2 class="wp-block-heading ar-h2 ar-h2--dock"><?php echo esc_html( arata_residences_t( 'inc_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-dock__p"} -->
<p class="ar-dock__p"><?php echo esc_html( arata_residences_t( 'inc_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"ar-ticks"} -->
<ul class="wp-block-list ar-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'inc_i1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'inc_i2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'inc_i3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'inc_i4' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'inc_i5' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'inc_i6' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'inc_i7' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:paragraph {"className":"ar-textlink"} -->
<p class="ar-textlink"><a href="#rooms"><?php echo esc_html( arata_residences_t( 'inc_link' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
