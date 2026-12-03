<?php
/**
 * Title: Page: waitlist
 * Slug: kikitori-cohort/page-newsletter
 * Categories: kikitori-cohort
 * Keywords: newsletter, waitlist
 * Viewport Width: 1440
 * Inserter: no
 * Description: Standalone waitlist page: headline, two short paragraphs and the newsletter form slot with a visible email field.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'nl_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1 kc-h1--page"} -->
<h1 class="wp-block-heading kc-h1 kc-h1--page"><?php echo esc_html( kikitori_cohort_t( 'nl_h' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kc-sec kc-sec--page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--page"><!-- wp:group {"className":"kc-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kc-narrow"><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kikitori_cohort_t( 'nl_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'nl_p2' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@kikitori-cohort.example', 'label' => kikitori_cohort_t( 'forms_email' ), 'submit' => kikitori_cohort_t( 'forms_subscribe' ), 'notice' => kikitori_cohort_t( 'forms_mail_notice' ), 'subject' => kikitori_cohort_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
