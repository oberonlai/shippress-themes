<?php
/**
 * Title: Home: method
 * Slug: genko-coach/front-method
 * Categories: genko-coach
 * Keywords: method, steps, process
 * Viewport Width: 1440
 * Description: A tab row with Method active and four steps in one row, each with a U-outline numeral and a rule that wipes in along the top.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"method","className":"gk-sec gk-method","layout":{"type":"default"}} -->
<section id="method" class="wp-block-group alignfull gk-sec gk-method"><!-- wp:group {"className":"gk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group gk-wrap">
<!-- wp:group {"tagName":"nav","className":"gk-tabs","layout":{"type":"default"}} -->
<nav class="wp-block-group gk-tabs" aria-label="<?php echo genko_coach_a( 'tabs_aria' ); ?>"><!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/#windows' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_windows' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab is-active"} -->
<p class="gk-tab is-active"><a href="<?php echo genko_coach_url( '/#method' ); ?>" aria-current="true"><?php echo esc_html( genko_coach_t( 'tab_method' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/#notes' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_notes' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-tab"} -->
<p class="gk-tab"><a href="<?php echo genko_coach_url( '/booking/' ); ?>"><?php echo esc_html( genko_coach_t( 'tab_book' ) ); ?></a></p>
<!-- /wp:paragraph --></nav>
<!-- /wp:group -->


<!-- wp:heading {"level":2,"className":"gk-h2"} -->
<h2 class="wp-block-heading gk-h2"><?php echo esc_html( genko_coach_t( 'method_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gk-steps sp-reveal sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group gk-steps sp-reveal sp-reveal--wipe">
<!-- wp:group {"className":"gk-step","layout":{"type":"default"}} -->
<div class="wp-block-group gk-step"><!-- wp:paragraph {"className":"gk-num"} -->
<p class="gk-num">01</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-step__t"} -->
<h3 class="wp-block-heading gk-step__t"><?php echo esc_html( genko_coach_t( 'm01_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-step__d"} -->
<p class="gk-step__d"><?php echo esc_html( genko_coach_t( 'm01_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-step__len"} -->
<p class="gk-step__len"><?php echo esc_html( genko_coach_t( 'm01_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-step","layout":{"type":"default"}} -->
<div class="wp-block-group gk-step"><!-- wp:paragraph {"className":"gk-num"} -->
<p class="gk-num">02</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-step__t"} -->
<h3 class="wp-block-heading gk-step__t"><?php echo esc_html( genko_coach_t( 'm02_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-step__d"} -->
<p class="gk-step__d"><?php echo esc_html( genko_coach_t( 'm02_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-step__len"} -->
<p class="gk-step__len"><?php echo esc_html( genko_coach_t( 'm02_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-step","layout":{"type":"default"}} -->
<div class="wp-block-group gk-step"><!-- wp:paragraph {"className":"gk-num"} -->
<p class="gk-num">03</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-step__t"} -->
<h3 class="wp-block-heading gk-step__t"><?php echo esc_html( genko_coach_t( 'm03_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-step__d"} -->
<p class="gk-step__d"><?php echo esc_html( genko_coach_t( 'm03_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-step__len"} -->
<p class="gk-step__len"><?php echo esc_html( genko_coach_t( 'm03_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gk-step","layout":{"type":"default"}} -->
<div class="wp-block-group gk-step"><!-- wp:paragraph {"className":"gk-num"} -->
<p class="gk-num">04</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"gk-step__t"} -->
<h3 class="wp-block-heading gk-step__t"><?php echo esc_html( genko_coach_t( 'm04_t' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gk-step__d"} -->
<p class="gk-step__d"><?php echo esc_html( genko_coach_t( 'm04_d' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-step__len"} -->
<p class="gk-step__len"><?php echo esc_html( genko_coach_t( 'm04_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
