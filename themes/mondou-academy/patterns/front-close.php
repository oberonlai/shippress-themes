<?php
/**
 * Title: Home: reserve close
 * Slug: mondou-academy/front-close
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed violet field: centred heading, short paragraph and the white reserve pill, then a 4:5 photograph in front of the oversized word MONDOU.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-close","anchor":"reserve","layout":{"type":"default"}} -->
<section id="reserve" class="wp-block-group alignfull mo-close"><!-- wp:group {"className":"mo-close__stack sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mo-close__stack sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"xx-large","className":"mo-close__h"} -->
<h2 class="wp-block-heading mo-close__h has-xx-large-font-size"><?php echo esc_html( mondou_academy_t( 'close_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mo-close__p"} -->
<p class="mo-close__p"><?php echo esc_html( mondou_academy_t( 'close_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"mo-btns"} -->
<div class="wp-block-buttons mo-btns"><!-- wp:button {"className":"mo-pill mo-pill--white"} -->
<div class="wp-block-button mo-pill mo-pill--white"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( mondou_academy_t( 'cta_reserve' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"mo-close__stage","layout":{"type":"default"}} -->
<div class="wp-block-group mo-close__stage"><!-- wp:paragraph {"className":"mo-word"} -->
<p class="mo-word"><?php echo esc_html( mondou_academy_t( 'close_word' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mo-close__img","width":1200,"height":1500} -->
<figure class="wp-block-image size-full mo-close__img"><img src="<?php echo mondou_academy_img( 'img-12.webp' ); ?>" alt="<?php echo mondou_academy_a( 'alt_img12' ); ?>" width="1200" height="1500"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
