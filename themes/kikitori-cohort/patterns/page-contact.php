<?php
/**
 * Title: Page: contact
 * Slug: kikitori-cohort/page-contact
 * Categories: kikitori-cohort
 * Keywords: contact
 * Viewport Width: 1440
 * Inserter: no
 * Description: Contact: address and hours, then the contact form slot with the mailto fallback.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'wm' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1"} -->
<h1 class="wp-block-heading kc-h1"><?php echo esc_html( kikitori_cohort_t( 'pg_contact_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kikitori_cohort_t( 'pg_contact_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kc-sec kc-sec--page kc-sec--split","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--page kc-sec--split"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:group {"className":"kc-split","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split"><!-- wp:group {"className":"kc-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__h"><!-- wp:heading {"level":2,"className":"kc-h2 kc-h2--split"} -->
<h2 class="wp-block-heading kc-h2 kc-h2--split"><?php echo esc_html( kikitori_cohort_t( 'pg_contact_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__b"><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'pg_contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'pg_contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-split","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split"><!-- wp:group {"className":"kc-split__h","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__h"><!-- wp:heading {"level":2,"className":"kc-h2 kc-h2--split"} -->
<h2 class="wp-block-heading kc-h2 kc-h2--split"><?php echo esc_html( kikitori_cohort_t( 'pg_contact_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-split__b","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__b"><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'pg_contact_s2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'pg_contact_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<div class="wp-block-buttons kc-btns"><div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kikitori-cohort.example?subject=<?php echo rawurlencode( kikitori_cohort_t( 'contact_subject' ) ); ?>"><?php echo esc_html( kikitori_cohort_t( 'contact_email' ) ); ?></a></div></div>
<?php
$kikitori_cohort_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $kikitori_cohort_fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
