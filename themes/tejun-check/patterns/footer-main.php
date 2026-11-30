<?php
/**
 * Title: Footer
 * Slug: tejun-check/footer-main
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Inserter: no
 * Description: Rust-grey footer continuing the closing arc: address, hours, emails and links to the inner pages.
 */
?>
<!-- wp:group {"className":"tj-footer tj-dark","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tj-footer tj-dark"><!-- wp:group {"className":"tj-in tj-fcols","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-fcols"><!-- wp:group {"className":"tj-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group tj-fcol"><!-- wp:paragraph {"className":"tj-fbrand"} -->
<p class="tj-fbrand"><?php echo esc_html( tejun_check_t( 'wm_name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-fsmall"} -->
<p class="tj-fsmall"><?php echo esc_html( tejun_check_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-fsmall"} -->
<p class="tj-fsmall"><?php echo esc_html( tejun_check_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group tj-fcol"><!-- wp:paragraph {"className":"tj-fhead"} -->
<p class="tj-fhead"><?php echo esc_html( tejun_check_t( 'f_pages' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/about/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_about' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/checks/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_checks_page' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/how-it-works/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_how' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/early-access/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_early' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/updates/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_updates' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group tj-fcol"><!-- wp:paragraph {"className":"tj-fhead"} -->
<p class="tj-fhead">&nbsp;</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/questions/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_faq' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/contact/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/privacy/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_privacy' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-flink"} -->
<p class="tj-flink"><a href="<?php echo tejun_check_url( '/terms/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_terms_page' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group tj-fcol"><!-- wp:paragraph {"className":"tj-fsmall"} -->
<p class="tj-fsmall"><a href="mailto:early@tejun-check.example"><?php echo esc_html( tejun_check_t( 'f_early' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-fsmall"} -->
<p class="tj-fsmall"><a href="mailto:hello@tejun-check.example"><?php echo esc_html( tejun_check_t( 'f_general' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-in tj-fbar","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-fbar"><!-- wp:paragraph {"className":"tj-fsmall"} -->
<p class="tj-fsmall"><?php echo esc_html( tejun_check_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-fsmall tj-ftop"} -->
<p class="tj-fsmall tj-ftop"><a href="#top"><?php echo esc_html( tejun_check_t( 'f_top' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
