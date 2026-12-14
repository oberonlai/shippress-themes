<?php
/**
 * Title: Page: The studio
 * Slug: mihon-studio/page-studio
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Plain page with a photo strip, the page word and a short body.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--head"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:html -->
<div class="mh-strip"><figure><img src="<?php echo mihon_studio_img( 'img-05.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img05' ); ?>" width="1400" height="1050" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead"><!-- wp:heading {"level":1,"className":"mh-h1 mh-h1--inner","fontSize":"xx-large"} -->
<h1 class="wp-block-heading mh-h1 mh-h1--inner has-xx-large-font-size"><?php echo esc_html( mihon_studio_t( 'pg_studio_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mh-lede","fontSize":"lead"} -->
<p class="mh-lede has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'pg_studio_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--basic","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--basic"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:paragraph {"className":"mh-prose","fontSize":"lead"} -->
<p class="mh-prose has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'pg_studio_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose","fontSize":"lead"} -->
<p class="mh-prose has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'pg_studio_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
