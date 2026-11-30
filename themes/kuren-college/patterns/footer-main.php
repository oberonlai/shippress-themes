<?php
/**
 * Title: Footer: slate band
 * Slug: kuren-college/footer-main
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Inserter: no
 * Description: Slate footer: the white wordmark block with address, hours and contact on the left, caps underlined links on the right, language links and the copyright line.
 */
?>
<!-- wp:group {"className":"kc-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kc-footer"><!-- wp:group {"className":"kc-in kc-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-footer__grid"><!-- wp:group {"className":"kc-footer__brand","layout":{"type":"default"}} -->
<div class="wp-block-group kc-footer__brand"><!-- wp:html -->
<a class="kc-brand kc-brand--foot" href="<?php echo kuren_college_url( '/' ); ?>" aria-label="<?php echo kuren_college_a( 'home_label' ); ?>"><svg class="kc-mark" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><rect x="1" y="1" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"/><path d="M1 21 21 1" fill="none" stroke="currentColor" stroke-width="2"/></svg><span class="kc-brand__name"><?php echo esc_html( kuren_college_t( 'wm_name' ) ); ?></span><span class="kc-brand__sub"><?php echo esc_html( kuren_college_t( 'wm_sub' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"kc-fsmall"} -->
<p class="kc-fsmall"><?php echo esc_html( kuren_college_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-fsmall"} -->
<p class="kc-fsmall"><?php echo esc_html( kuren_college_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-fsmall"} -->
<p class="kc-fsmall"><?php echo esc_html( kuren_college_t( 'f_contact' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-footer__links","layout":{"type":"default"}} -->
<div class="wp-block-group kc-footer__links"><!-- wp:paragraph {"className":"kc-flink"} -->
<p class="kc-flink"><a href="<?php echo kuren_college_url( '/about/' ); ?>"><?php echo esc_html( kuren_college_t( 'nav_about' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-flink"} -->
<p class="kc-flink"><a href="<?php echo kuren_college_url( '/courses/' ); ?>"><?php echo esc_html( kuren_college_t( 'nav_courses' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-flink"} -->
<p class="kc-flink"><a href="<?php echo kuren_college_url( '/course-week/' ); ?>"><?php echo esc_html( kuren_college_t( 'nav_week' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-flink"} -->
<p class="kc-flink"><a href="<?php echo kuren_college_url( '/instructors/' ); ?>"><?php echo esc_html( kuren_college_t( 'nav_instr' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-flink"} -->
<p class="kc-flink"><a href="<?php echo kuren_college_url( '/the-yard/' ); ?>"><?php echo esc_html( kuren_college_t( 'nav_yard' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-flink"} -->
<p class="kc-flink"><a href="<?php echo kuren_college_url( '/fees/' ); ?>"><?php echo esc_html( kuren_college_t( 'nav_fees' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-flink"} -->
<p class="kc-flink"><a href="<?php echo kuren_college_url( '/contact/' ); ?>"><?php echo esc_html( kuren_college_t( 'nav_contact' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-flink"} -->
<p class="kc-flink"><a href="<?php echo kuren_college_url( '/newsletter/' ); ?>"><?php echo esc_html( kuren_college_t( 'nav_notes' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-in kc-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-footer__bar"><!-- wp:paragraph {"className":"kc-flang"} -->
<p class="kc-flang"><?php echo esc_html( kuren_college_t( 'f_langs' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-fsmall"} -->
<p class="kc-fsmall"><?php echo esc_html( kuren_college_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
