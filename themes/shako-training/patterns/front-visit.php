<?php
/**
 * Title: Home: visit the yard
 * Slug: shako-training/front-visit
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Description: Address, hours and directions beside the reception illustration.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"visit","className":"sh-sec sh-visit","layout":{"type":"default"}} -->
<section id="visit" class="wp-block-group alignfull sh-sec sh-visit"><!-- wp:group {"className":"sh-visit__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sh-visit__grid"><!-- wp:group {"className":"sh-visit__text","layout":{"type":"default"}} -->
<div class="wp-block-group sh-visit__text"><!-- wp:heading {"level":2,"className":"sh-title sh-title--left"} -->
<h2 class="wp-block-heading sh-title sh-title--left"><?php echo esc_html( shako_training_t( 'visit_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-body"} -->
<p class="sh-body"><?php echo esc_html( shako_training_t( 'visit_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-body"} -->
<p class="sh-body"><?php echo esc_html( shako_training_t( 'visit_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"sh-visit__btns"} -->
<div class="wp-block-buttons sh-visit__btns">
<!-- wp:button {"className":"sh-pill sh-pill--solid"} -->
<div class="wp-block-button sh-pill sh-pill--solid"><a class="wp-block-button__link wp-element-button" href="<?php echo shako_training_url( '/book/' ); ?>"><?php echo esc_html( shako_training_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline sh-pill"} -->
<div class="wp-block-button is-style-outline sh-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo shako_training_url( '/contact/' ); ?>"><?php echo esc_html( shako_training_t( 'visit_cta2' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sh-visit__img"} -->
<figure class="wp-block-image size-full sh-visit__img"><img src="<?php echo shako_training_img( 'reception.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p14' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
