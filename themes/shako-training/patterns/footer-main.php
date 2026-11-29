<?php
/**
 * Title: Footer
 * Slug: shako-training/footer-main
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Inserter: no
 * Description: Pale sage gradient footer with the address, three link columns and a copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"sh-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sh-footer"><!-- wp:group {"className":"sh-fcols","layout":{"type":"default"}} -->
<div class="wp-block-group sh-fcols"><!-- wp:group {"className":"sh-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sh-fcol"><!-- wp:paragraph {"className":"sh-fbrand"} -->
<p class="sh-fbrand"><?php echo esc_html( shako_training_t( 'wm_name' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-fsmall"} -->
<p class="sh-fsmall"><?php echo esc_html( shako_training_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-fsmall"} -->
<p class="sh-fsmall"><?php echo esc_html( shako_training_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-fsmall"} -->
<p class="sh-fsmall"><a href="tel:+0001610402711"><?php echo esc_html( shako_training_t( 'f_phone' ) ); ?></a> · <a href="mailto:hello@shako-training.example"><?php echo esc_html( shako_training_t( 'f_email' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sh-fcol"><!-- wp:paragraph {"className":"sh-fhead"} -->
<p class="sh-fhead"><?php echo esc_html( shako_training_t( 'f_h1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/courses/' ); ?>"><?php echo esc_html( shako_training_t( 'nav_courses' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/schedule/' ); ?>"><?php echo esc_html( shako_training_t( 'nav_schedule' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/training-days/' ); ?>"><?php echo esc_html( shako_training_t( 'nav_days' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sh-fcol"><!-- wp:paragraph {"className":"sh-fhead"} -->
<p class="sh-fhead"><?php echo esc_html( shako_training_t( 'f_h2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/instructors/' ); ?>"><?php echo esc_html( shako_training_t( 'nav_instructors' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/employers/' ); ?>"><?php echo esc_html( shako_training_t( 'nav_employers' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/stories/' ); ?>"><?php echo esc_html( shako_training_t( 'nav_stories' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sh-fcol"><!-- wp:paragraph {"className":"sh-fhead"} -->
<p class="sh-fhead"><?php echo esc_html( shako_training_t( 'f_h3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/contact/' ); ?>"><?php echo esc_html( shako_training_t( 'nav_visit' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/faq/' ); ?>"><?php echo esc_html( shako_training_t( 'util_faq' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-flink"} -->
<p class="sh-flink"><a href="<?php echo shako_training_url( '/newsletter/' ); ?>"><?php echo esc_html( shako_training_t( 'f_newsletter' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-fbottom","layout":{"type":"default"}} -->
<div class="wp-block-group sh-fbottom"><!-- wp:paragraph {"className":"sh-fsmall"} -->
<p class="sh-fsmall"><?php echo esc_html( shako_training_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
