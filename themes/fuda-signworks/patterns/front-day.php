<?php
/**
 * Title: Home: a survey day as hour-by-hour rows
 * Slug: fuda-signworks/front-day
 * Categories: fuda-signworks
 * Keywords: signage, survey day, daily routine
 * Viewport Width: 1440
 * Description: Two columns: the section word and a short paragraph on the left, six hairline rows (time, what we do, what you get) on the right.
 */
?>
<!-- wp:group {"className":"fs-sec fs-day","tagName":"section","align":"full","anchor":"survey-day","layout":{"type":"default"}} -->
<section id="survey-day" class="wp-block-group alignfull fs-sec fs-day"><!-- wp:group {"className":"fs-in fs-day__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-day__grid"><!-- wp:group {"className":"fs-day__intro","layout":{"type":"default"}} -->
<div class="wp-block-group fs-day__intro"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'day_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-p sp-reveal sp-reveal--up"} -->
<p class="fs-p sp-reveal sp-reveal--up"><?php echo esc_html( fuda_signworks_t( 'day_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-day__rows","layout":{"type":"default"}} -->
<div class="wp-block-group fs-day__rows"><!-- wp:group {"className":"fs-drow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-drow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-drow__t"} -->
<p class="fs-drow__t"><?php echo esc_html( fuda_signworks_t( 'day1_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__do"} -->
<p class="fs-drow__do"><?php echo esc_html( fuda_signworks_t( 'day1_do' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__get"} -->
<p class="fs-drow__get"><?php echo esc_html( fuda_signworks_t( 'day1_get' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-drow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-drow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-drow__t"} -->
<p class="fs-drow__t"><?php echo esc_html( fuda_signworks_t( 'day2_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__do"} -->
<p class="fs-drow__do"><?php echo esc_html( fuda_signworks_t( 'day2_do' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__get"} -->
<p class="fs-drow__get"><?php echo esc_html( fuda_signworks_t( 'day2_get' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-drow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-drow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-drow__t"} -->
<p class="fs-drow__t"><?php echo esc_html( fuda_signworks_t( 'day3_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__do"} -->
<p class="fs-drow__do"><?php echo esc_html( fuda_signworks_t( 'day3_do' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__get"} -->
<p class="fs-drow__get"><?php echo esc_html( fuda_signworks_t( 'day3_get' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-drow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-drow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-drow__t"} -->
<p class="fs-drow__t"><?php echo esc_html( fuda_signworks_t( 'day4_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__do"} -->
<p class="fs-drow__do"><?php echo esc_html( fuda_signworks_t( 'day4_do' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__get"} -->
<p class="fs-drow__get"><?php echo esc_html( fuda_signworks_t( 'day4_get' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-drow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-drow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-drow__t"} -->
<p class="fs-drow__t"><?php echo esc_html( fuda_signworks_t( 'day5_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__do"} -->
<p class="fs-drow__do"><?php echo esc_html( fuda_signworks_t( 'day5_do' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__get"} -->
<p class="fs-drow__get"><?php echo esc_html( fuda_signworks_t( 'day5_get' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-drow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-drow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"fs-drow__t"} -->
<p class="fs-drow__t"><?php echo esc_html( fuda_signworks_t( 'day6_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__do"} -->
<p class="fs-drow__do"><?php echo esc_html( fuda_signworks_t( 'day6_do' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-drow__get"} -->
<p class="fs-drow__get"><?php echo esc_html( fuda_signworks_t( 'day6_get' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
