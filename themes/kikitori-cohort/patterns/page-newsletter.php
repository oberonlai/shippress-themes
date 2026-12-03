<?php
/**
 * Title: Page: waitlist
 * Slug: kikitori-cohort/page-newsletter
 * Categories: kikitori-cohort
 * Keywords: newsletter
 * Viewport Width: 1440
 * Inserter: no
 * Description: Standalone waitlist page: headline, what the email holds, how to join and the newsletter form slot with a visible email field.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'wm' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1"} -->
<h1 class="wp-block-heading kc-h1"><?php echo esc_html( kikitori_cohort_t( 'pg_newsletter_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kikitori_cohort_t( 'pg_newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kc-sec kc-sec--page kc-sec--split","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--page kc-sec--split"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:group {"className":"kc-split","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split"><!-- wp:group {"className":"kc-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__h"><!-- wp:heading {"level":2,"className":"kc-h2 kc-h2--split"} -->
<h2 class="wp-block-heading kc-h2 kc-h2--split"><?php echo esc_html( kikitori_cohort_t( 'pg_newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__b"><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'pg_newsletter_s1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'pg_newsletter_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-split","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split"><!-- wp:group {"className":"kc-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__h"><!-- wp:heading {"level":2,"className":"kc-h2 kc-h2--split"} -->
<h2 class="wp-block-heading kc-h2 kc-h2--split"><?php echo esc_html( kikitori_cohort_t( 'pg_newsletter_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__b"><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'pg_newsletter_s2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'pg_newsletter_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@kikitori-cohort.example', 'label' => kikitori_cohort_t( 'forms_email' ), 'submit' => kikitori_cohort_t( 'forms_subscribe' ), 'notice' => kikitori_cohort_t( 'forms_mail_notice' ), 'subject' => kikitori_cohort_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
