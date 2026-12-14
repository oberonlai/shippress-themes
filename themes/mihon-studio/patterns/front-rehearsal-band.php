<?php
/**
 * Title: Home: rehearsal band with parallax photo
 * Slug: mihon-studio/front-rehearsal-band
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed parallax photograph of a rehearsal room with the giant line low-left, meta line top-right and a scroll cue bottom-right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-band sp-parallax","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-band sp-parallax"><!-- wp:html -->
<figure class="mh-band__fig"><img src="<?php echo mihon_studio_img( 'img-13.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img13' ); ?>" width="2000" height="1125" loading="lazy"/></figure><div class="mh-band__shade" aria-hidden="true"></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-band__fg","layout":{"type":"default"}} -->
<div class="wp-block-group mh-band__fg"><!-- wp:paragraph {"className":"mh-band__meta"} -->
<p class="mh-band__meta"><?php echo esc_html( mihon_studio_t( 'band_meta' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mh-band__h","fontSize":"huge"} -->
<h2 class="wp-block-heading mh-band__h has-huge-font-size"><?php echo esc_html( mihon_studio_t( 'band_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mh-band__cue"} -->
<p class="mh-band__cue"><a href="#method"><?php echo esc_html( mihon_studio_t( 'band_cue' ) ); ?> <span aria-hidden="true">↓</span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
