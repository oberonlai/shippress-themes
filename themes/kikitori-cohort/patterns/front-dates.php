<?php
/**
 * Title: Home: cohort dates
 * Slug: kikitori-cohort/front-dates
 * Categories: kikitori-cohort
 * Keywords: home
 * Viewport Width: 1440
 * Description: Three ruled rows with giant two-tone cohort numerals, dates, format and seats, then the one pill.
 */
?>
<!-- wp:group {"className":"kc-sec kc-dates","tagName":"section","align":"full","anchor":"dates","layout":{"type":"default"}} -->
<section id="dates" class="wp-block-group alignfull kc-sec kc-dates"><!-- wp:group {"className":"kc-wide ","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide "><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'dates_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kikitori_cohort_t( 'dates_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"kc-dates__rows","layout":{"type":"default"}} -->
<div class="wp-block-group kc-dates__rows"><!-- wp:html -->
<div class="kc-date"><p class="kc-num kc-num--c sp-reveal sp-reveal--wipe" role="img" aria-label="<?php echo kikitori_cohort_a( 'dt1_aria' ); ?>"><span class="kc-num__a" aria-hidden="true"><?php echo esc_html( kikitori_cohort_t( 'dt1_a' ) ); ?></span><span class="kc-num__b" aria-hidden="true"><?php echo esc_html( kikitori_cohort_t( 'dt1_b' ) ); ?></span></p><div class="kc-date__b"><p class="kc-date__d"><?php echo esc_html( kikitori_cohort_t( 'dt1_d' ) ); ?></p><p class="kc-date__x"><?php echo esc_html( kikitori_cohort_t( 'dt1_x' ) ); ?></p></div><p class="kc-date__s"><?php echo esc_html( kikitori_cohort_t( 'seats_word' ) ); ?></p></div>
<!-- /wp:html --><!-- wp:html -->
<div class="kc-date"><p class="kc-num kc-num--c sp-reveal sp-reveal--wipe" role="img" aria-label="<?php echo kikitori_cohort_a( 'dt2_aria' ); ?>"><span class="kc-num__a" aria-hidden="true"><?php echo esc_html( kikitori_cohort_t( 'dt2_a' ) ); ?></span><span class="kc-num__b" aria-hidden="true"><?php echo esc_html( kikitori_cohort_t( 'dt2_b' ) ); ?></span></p><div class="kc-date__b"><p class="kc-date__d"><?php echo esc_html( kikitori_cohort_t( 'dt2_d' ) ); ?></p><p class="kc-date__x"><?php echo esc_html( kikitori_cohort_t( 'dt2_x' ) ); ?></p></div><p class="kc-date__s"><?php echo esc_html( kikitori_cohort_t( 'seats_word' ) ); ?></p></div>
<!-- /wp:html --><!-- wp:html -->
<div class="kc-date"><p class="kc-num kc-num--c sp-reveal sp-reveal--wipe" role="img" aria-label="<?php echo kikitori_cohort_a( 'dt3_aria' ); ?>"><span class="kc-num__a" aria-hidden="true"><?php echo esc_html( kikitori_cohort_t( 'dt3_a' ) ); ?></span><span class="kc-num__b" aria-hidden="true"><?php echo esc_html( kikitori_cohort_t( 'dt3_b' ) ); ?></span></p><div class="kc-date__b"><p class="kc-date__d"><?php echo esc_html( kikitori_cohort_t( 'dt3_d' ) ); ?></p><p class="kc-date__x"><?php echo esc_html( kikitori_cohort_t( 'dt3_x' ) ); ?></p></div><p class="kc-date__s"><?php echo esc_html( kikitori_cohort_t( 'seats_word' ) ); ?></p></div>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-dates__cta","layout":{"type":"default"}} -->
<div class="wp-block-group kc-dates__cta"><!-- wp:buttons {"className":"kc-btns "} -->
<div class="wp-block-buttons kc-btns "><!-- wp:button {"className":"kc-pill"} -->
<div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo kikitori_cohort_url( '/admissions/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->