<?php
/**
 * Title: Front: announcement band and three tiles
 * Slug: rinsho-society/front-brief
 * Categories: rinsho-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: A full-width mauve announcement band with one sentence, then three flat tiles with solid header bars: briefs, reading circles and the help desk.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rs-brief","layout":{"type":"default"},"anchor":"brief"} -->
<section id="brief" class="wp-block-group alignfull rs-brief"><!-- wp:group {"className":"rs-announce","layout":{"type":"default"}} -->
<div class="wp-block-group rs-announce"><!-- wp:paragraph {"className":"rs-announce__text"} -->
<p class="rs-announce__text"><?php echo wp_kses_post( rinsho_society_t( 'k54f32605' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-brief__tiles","layout":{"type":"default"}} -->
<div class="wp-block-group rs-brief__tiles"><!-- wp:group {"className":"rs-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group rs-wrap"><!-- wp:group {"className":"rs-tiles sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group rs-tiles sp-stagger"><!-- wp:group {"className":"rs-tile sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-tile sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-tile__bar"} -->
<p class="rs-tile__bar"><?php echo wp_kses_post( rinsho_society_t( 'kb9aad75a' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"rs-tile__img"} -->
<figure class="wp-block-image size-full rs-tile__img"><img src="<?php echo rinsho_society_img( 'brief-pages.webp' ); ?>" alt="<?php echo esc_attr( 'Hands annotate two printed pages with a mauve pen.' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"rs-tile__text"} -->
<p class="rs-tile__text"><?php echo wp_kses_post( rinsho_society_t( 'kbc22dcbd' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/library/"><?php echo wp_kses_post( rinsho_society_t( 'k2bcf65fa' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-tile sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-tile sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-tile__bar"} -->
<p class="rs-tile__bar"><?php echo wp_kses_post( rinsho_society_t( 'kee128fa0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"rs-tile__img"} -->
<figure class="wp-block-image size-full rs-tile__img"><img src="<?php echo rinsho_society_img( 'reading-circle.webp' ); ?>" alt="<?php echo esc_attr( 'Eight people around a long table discuss printed pages together.' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"rs-tile__text"} -->
<p class="rs-tile__text"><?php echo wp_kses_post( rinsho_society_t( 'kc2317a8d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/reading-circles/"><?php echo wp_kses_post( rinsho_society_t( 'k611a1eeb' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"rs-tile sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group rs-tile sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"rs-tile__bar"} -->
<p class="rs-tile__bar"><?php echo wp_kses_post( rinsho_society_t( 'kfa15e0e2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"rs-tile__img"} -->
<figure class="wp-block-image size-full rs-tile__img"><img src="<?php echo rinsho_society_img( 'helpdesk-headset.webp' ); ?>" alt="<?php echo esc_attr( 'A man with a headset works at a help desk laptop.' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"rs-tile__text"} -->
<p class="rs-tile__text"><?php echo wp_kses_post( rinsho_society_t( 'k0cf9edd4' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rs-link"} -->
<p class="rs-link"><a href="/help-desk/"><?php echo wp_kses_post( rinsho_society_t( 'kd950740f' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
