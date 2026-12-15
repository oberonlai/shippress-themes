<?php
/**
 * Title: Home: control-room parallax band
 * Slug: hatsugen-studio/front-control
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-width 60vh band with the control-room photo drifting behind a solid ink quote card (the card is outside the moving layer).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hs-ctrl","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hs-ctrl"><!-- wp:group {"className":"hs-ctrl__bg sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group hs-ctrl__bg sp-parallax"><!-- wp:image {"className":"hs-ctrl__img"} -->
<figure class="wp-block-image hs-ctrl__img"><img src="<?php echo hatsugen_studio_img( 'room-control.webp' ); ?>" alt="<?php echo hatsugen_studio_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"hs-ctrl__fg","layout":{"type":"default"}} -->
<div class="wp-block-group hs-ctrl__fg"><!-- wp:group {"className":"hs-ctrl__card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hs-ctrl__card sp-reveal sp-reveal--up"><!-- wp:heading {"className":"hs-ctrl__t"} -->
<h2 class="wp-block-heading hs-ctrl__t"><?php echo esc_html( hatsugen_studio_t( 'ctrl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-ctrl__q"} -->
<p class="hs-ctrl__q"><?php echo esc_html( hatsugen_studio_t( 'ctrl_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hs-ctrl__by"} -->
<p class="hs-ctrl__by"><?php echo esc_html( hatsugen_studio_t( 'ctrl_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
