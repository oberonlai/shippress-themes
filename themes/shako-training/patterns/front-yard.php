<?php
/**
 * Title: Home: parallax yard band
 * Slug: shako-training/front-yard
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Description: Full-width yard panorama that moves slower than the page, with a solid pine quote card on a separate fixed layer.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-yard sp-parallax","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-yard sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-yard__bg"} -->
<figure class="wp-block-image size-full sh-yard__bg"><img src="<?php echo shako_training_img( 'yard-wide.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p11' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"sh-yard__fg","layout":{"type":"default"}} -->
<div class="wp-block-group sh-yard__fg"><!-- wp:group {"className":"sh-yard__card","layout":{"type":"default"}} -->
<div class="wp-block-group sh-yard__card"><!-- wp:paragraph {"className":"sh-yard__q"} -->
<p class="sh-yard__q"><?php echo esc_html( shako_training_t( 'yard_q' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-yard__by"} -->
<p class="sh-yard__by"><?php echo esc_html( shako_training_t( 'yard_by' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-yard__go"} -->
<p class="sh-yard__go"><a href="<?php echo shako_training_url( '/about/' ); ?>"><?php echo esc_html( shako_training_t( 'yard_cta' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
