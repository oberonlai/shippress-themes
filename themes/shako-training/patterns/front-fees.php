<?php
/**
 * Title: Home: fees table
 * Slug: shako-training/front-fees
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Description: Seven course fees in a full-width table that stacks on small screens.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"fees","className":"sh-sec sh-fees-sec","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull sh-sec sh-fees-sec"><!-- wp:group {"className":"sh-titlebox","layout":{"type":"default"}} -->
<div class="wp-block-group sh-titlebox"><!-- wp:heading {"level":2,"className":"sh-title"} -->
<h2 class="wp-block-heading sh-title"><?php echo esc_html( shako_training_t( 'fees_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-label"} -->
<p class="sh-label"><?php echo esc_html( shako_training_t( 'fees_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"sh-note"} -->
<p class="sh-note"><?php echo esc_html( shako_training_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="sh-table"><table class="sh-fees"><thead><tr><th scope="col"><?php echo esc_html( shako_training_t( 'fees_c' ) ); ?></th><th scope="col"><?php echo esc_html( shako_training_t( 'fees_d' ) ); ?></th><th scope="col"><?php echo esc_html( shako_training_t( 'fees_p' ) ); ?></th></tr></thead><tbody><tr><td data-label="<?php echo esc_attr( shako_training_t( 'fees_c' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee1_n' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_d' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee1_d' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_p' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee1_p' ) ); ?></td></tr><tr><td data-label="<?php echo esc_attr( shako_training_t( 'fees_c' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee2_n' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_d' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee2_d' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_p' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee2_p' ) ); ?></td></tr><tr><td data-label="<?php echo esc_attr( shako_training_t( 'fees_c' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee3_n' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_d' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee3_d' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_p' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee3_p' ) ); ?></td></tr><tr><td data-label="<?php echo esc_attr( shako_training_t( 'fees_c' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee4_n' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_d' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee4_d' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_p' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee4_p' ) ); ?></td></tr><tr><td data-label="<?php echo esc_attr( shako_training_t( 'fees_c' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee5_n' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_d' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee5_d' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_p' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee5_p' ) ); ?></td></tr><tr><td data-label="<?php echo esc_attr( shako_training_t( 'fees_c' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee6_n' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_d' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee6_d' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_p' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee6_p' ) ); ?></td></tr><tr><td data-label="<?php echo esc_attr( shako_training_t( 'fees_c' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee7_n' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_d' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee7_d' ) ); ?></td><td data-label="<?php echo esc_attr( shako_training_t( 'fees_p' ) ); ?>"><?php echo esc_html( shako_training_t( 'fee7_p' ) ); ?></td></tr></tbody></table></div>
<!-- /wp:html -->

<!-- wp:buttons {"className":"sh-fees__cta"} -->
<div class="wp-block-buttons sh-fees__cta">
<!-- wp:button {"className":"sh-pill sh-pill--solid"} -->
<div class="wp-block-button sh-pill sh-pill--solid"><a class="wp-block-button__link wp-element-button" href="<?php echo shako_training_url( '/book/' ); ?>"><?php echo esc_html( shako_training_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
