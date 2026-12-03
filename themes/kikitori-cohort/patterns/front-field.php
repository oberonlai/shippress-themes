<?php
/**
 * Title: Home: a day in the field
 * Slug: kikitori-cohort/front-field
 * Categories: kikitori-cohort
 * Keywords: home
 * Viewport Width: 1440
 * Description: Full-bleed parallax photo band with a white card of four ruled time rows overlapping its foot.
 */
?>
<!-- wp:group {"className":"kc-field","tagName":"section","align":"full","anchor":"field","layout":{"type":"default"}} -->
<section id="field" class="wp-block-group alignfull kc-field"><!-- wp:group {"className":"kc-field__band sp-parallax","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kc-field__band sp-parallax"><!-- wp:html -->
<figure class="kc-field__fig"><img src="<?php echo kikitori_cohort_img( 'p06.webp' ); ?>" alt="<?php echo kikitori_cohort_a( 'alt_p06' ); ?>" width="1568" height="672" loading="lazy"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-wide ","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide "><!-- wp:group {"className":"kc-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'field_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kc-h2 kc-h2--card"} -->
<h2 class="wp-block-heading kc-h2 kc-h2--card"><?php echo esc_html( kikitori_cohort_t( 'field_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<div class="kc-day"><div class="kc-day__row"><span class="kc-day__t"><?php echo esc_html( kikitori_cohort_t( 'field_t1' ) ); ?></span><span class="kc-day__x"><?php echo esc_html( kikitori_cohort_t( 'field_x1' ) ); ?></span></div><div class="kc-day__row"><span class="kc-day__t"><?php echo esc_html( kikitori_cohort_t( 'field_t2' ) ); ?></span><span class="kc-day__x"><?php echo esc_html( kikitori_cohort_t( 'field_x2' ) ); ?></span></div><div class="kc-day__row"><span class="kc-day__t"><?php echo esc_html( kikitori_cohort_t( 'field_t3' ) ); ?></span><span class="kc-day__x"><?php echo esc_html( kikitori_cohort_t( 'field_x3' ) ); ?></span></div><div class="kc-day__row"><span class="kc-day__t"><?php echo esc_html( kikitori_cohort_t( 'field_t4' ) ); ?></span><span class="kc-day__x"><?php echo esc_html( kikitori_cohort_t( 'field_x4' ) ); ?></span></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
