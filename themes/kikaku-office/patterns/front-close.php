<?php
/**
 * Title: Home: parallax photo band and the single way to book
 * Slug: kikaku-office/front-close
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Description: Full-width parallax photograph with no text on it, then a centred close with a dashed stub, the four booking parts and two square buttons.
 */
?>
<!-- wp:group {"className":"kk-band sp-parallax kk-par-10","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-band sp-parallax kk-par-10"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kikaku_office_img( 'r1-office.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_r1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-sec kk-close","tagName":"section","anchor":"close","align":"full","layout":{"type":"default"}} -->
<section id="close" class="wp-block-group alignfull kk-sec kk-close"><!-- wp:html -->
<span class="kk-stub" aria-hidden="true"></span><span class="kk-ring kk-ring--c" aria-hidden="true"></span>
<!-- /wp:html -->
<!-- wp:heading {"level":2,"className":"kk-h2 kk-h2--c3"} -->
<h2 class="wp-block-heading kk-h2 kk-h2--c3"><?php echo esc_html( kikaku_office_t( 'cl_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p kk-p--c"} -->
<p class="kk-p kk-p--c"><?php echo esc_html( kikaku_office_t( 'cl_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"kk-close__btns","layout":{"type":"default"}} -->
<div class="wp-block-group kk-close__btns"><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-sq kk-sq--b kk-sq--cal"} -->
<div class="wp-block-button kk-sq kk-sq--b kk-sq--cal"><a class="wp-block-button__link wp-element-button" href="<?php echo kikaku_office_url( '/working-session/' ); ?>"><?php echo esc_html( kikaku_office_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-sq kk-sq--a kk-sq--mail"} -->
<div class="wp-block-button kk-sq kk-sq--a kk-sq--mail"><a class="wp-block-button__link wp-element-button" href="<?php echo kikaku_office_url( '/contact/' ); ?>"><?php echo esc_html( kikaku_office_t( 'cl_ask' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
