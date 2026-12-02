<?php
/**
 * Title: Home: three participant stories
 * Slug: toki-workshops/front-stories
 * Categories: toki-workshops
 * Keywords: workshop, landing
 * Viewport Width: 1440
 * Description: A framed banner photo, then three first-person quotes separated by hairlines.
 */
?>
<!-- wp:group {"className":"tk-sec tk-sec--cream","tagName":"section","align":"full","anchor":"stories","layout":{"type":"default"}} -->
<section id="stories" class="wp-block-group alignfull tk-sec tk-sec--cream"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Stories"><span class="sp-reveal sp-reveal--up" aria-hidden="true">S</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">t</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">o</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">r</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">i</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">s</span></p>
<!-- /wp:html --><!-- wp:heading {"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'stories_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<figure class="tk-stories__img"><img src="<?php echo toki_workshops_img( 'p13.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p13' ); ?>" width="1280" height="542"/></figure>
<!-- /wp:html --><!-- wp:group {"className":"tk-quotes","layout":{"type":"default"}} -->
<div class="wp-block-group tk-quotes"><!-- wp:group {"className":"tk-quote","layout":{"type":"default"}} -->
<div class="wp-block-group tk-quote"><!-- wp:paragraph {"className":"tk-quote__q"} -->
<p class="tk-quote__q"><?php echo esc_html( toki_workshops_t( 'story1_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-quote__n"} -->
<p class="tk-quote__n"><?php echo esc_html( toki_workshops_t( 'story1_n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-quote","layout":{"type":"default"}} -->
<div class="wp-block-group tk-quote"><!-- wp:paragraph {"className":"tk-quote__q"} -->
<p class="tk-quote__q"><?php echo esc_html( toki_workshops_t( 'story2_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-quote__n"} -->
<p class="tk-quote__n"><?php echo esc_html( toki_workshops_t( 'story2_n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-quote","layout":{"type":"default"}} -->
<div class="wp-block-group tk-quote"><!-- wp:paragraph {"className":"tk-quote__q"} -->
<p class="tk-quote__q"><?php echo esc_html( toki_workshops_t( 'story3_q' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-quote__n"} -->
<p class="tk-quote__n"><?php echo esc_html( toki_workshops_t( 'story3_n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
