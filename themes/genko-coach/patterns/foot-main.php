<?php
/**
 * Title: Footer
 * Slug: genko-coach/foot-main
 * Categories: genko-coach
 * Keywords: footer, address, hours
 * Viewport Width: 1440
 * Inserter: no
 * Description: White footer with a hairline top: wordmark, tagline and address; the page list as hairline rows; hours; legal and window-letter links; the copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"gk-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gk-footer"><!-- wp:group {"className":"gk-fcols","layout":{"type":"default"}} -->
<div class="wp-block-group gk-fcols"><!-- wp:group {"className":"gk-fcol gk-fcol--brand","layout":{"type":"default"}} -->
<div class="wp-block-group gk-fcol gk-fcol--brand"><!-- wp:paragraph {"className":"gk-fmark"} -->
<p class="gk-fmark"><?php echo esc_html( genko_coach_t( 'site_title' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-ftag"} -->
<p class="gk-ftag"><?php echo esc_html( genko_coach_t( 'tagline' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-faddr"} -->
<p class="gk-faddr"><?php echo esc_html( genko_coach_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group gk-fcol"><!-- wp:paragraph {"className":"gk-flabel"} -->
<p class="gk-flabel"><?php echo esc_html( genko_coach_t( 'f_pages' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/windows/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_windows' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/method/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_method' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/fees/' ); ?>"><?php echo esc_html( genko_coach_t( 'nav_fees' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/coach/' ); ?>"><?php echo esc_html( genko_coach_t( 'nav_coach' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/stories/' ); ?>"><?php echo esc_html( genko_coach_t( 'nav_stories' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/faq/' ); ?>"><?php echo esc_html( genko_coach_t( 'lbl_faq' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/about/' ); ?>"><?php echo esc_html( genko_coach_t( 'nav_about' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/notes/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_notes' ) ); ?></a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group gk-fcol"><!-- wp:paragraph {"className":"gk-flabel"} -->
<p class="gk-flabel"><?php echo esc_html( genko_coach_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-fhours"} -->
<p class="gk-fhours"><?php echo esc_html( genko_coach_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-fhours"} -->
<p class="gk-fhours"><?php echo esc_html( genko_coach_t( 'foot_calls' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group gk-fcol"><!-- wp:paragraph {"className":"gk-flabel"} -->
<p class="gk-flabel"><?php echo esc_html( genko_coach_t( 'f_studio' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'cta' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/newsletter/' ); ?>"><?php echo esc_html( genko_coach_t( 'foot_letter' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/privacy/' ); ?>"><?php echo esc_html( genko_coach_t( 'foot_privacy' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-flink"} -->
<p class="gk-flink"><a href="<?php echo genko_coach_url( '/terms/' ); ?>"><?php echo esc_html( genko_coach_t( 'foot_terms' ) ); ?></a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gk-fcopy"} -->
<p class="gk-fcopy"><?php echo esc_html( genko_coach_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
