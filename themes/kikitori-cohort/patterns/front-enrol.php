<?php
/**
 * Title: Home: enrol and waitlist
 * Slug: kikitori-cohort/front-enrol
 * Categories: kikitori-cohort
 * Keywords: home
 * Viewport Width: 1440
 * Description: Ink band: the headline and the pill (inverted on sunflower) on the left, the waitlist form slot on the right.
 */
?>
<!-- wp:group {"className":"kc-enrol","tagName":"section","align":"full","anchor":"enrol","layout":{"type":"default"}} -->
<section id="enrol" class="wp-block-group alignfull kc-enrol"><!-- wp:group {"className":"kc-wide kc-enrol__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide kc-enrol__in"><!-- wp:group {"className":"kc-enrol__l","layout":{"type":"default"}} -->
<div class="wp-block-group kc-enrol__l"><!-- wp:paragraph {"className":"kc-eyebrow kc-eyebrow--sun"} -->
<p class="kc-eyebrow kc-eyebrow--sun"><?php echo esc_html( kikitori_cohort_t( 'en_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kc-h2 kc-h2--dark"} -->
<h2 class="wp-block-heading kc-h2 kc-h2--dark"><?php echo esc_html( kikitori_cohort_t( 'en_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-body kc-body--dark"} -->
<p class="kc-body kc-body--dark"><?php echo esc_html( kikitori_cohort_t( 'en_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kc-btns kc-btns--sun"} -->
<div class="wp-block-buttons kc-btns kc-btns--sun"><!-- wp:button {"className":"kc-pill"} -->
<div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo kikitori_cohort_url( '/admissions/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-enrol__r kc-dark","layout":{"type":"default"}} -->
<div class="wp-block-group kc-enrol__r kc-dark"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@kikitori-cohort.example', 'label' => kikitori_cohort_t( 'forms_email' ), 'submit' => kikitori_cohort_t( 'forms_subscribe' ), 'notice' => kikitori_cohort_t( 'forms_mail_notice' ), 'subject' => kikitori_cohort_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
