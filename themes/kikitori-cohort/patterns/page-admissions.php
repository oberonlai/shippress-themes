<?php
/**
 * Title: Page: admissions
 * Slug: kikitori-cohort/page-admissions
 * Categories: kikitori-cohort
 * Keywords: admissions, apply
 * Viewport Width: 1440
 * Inserter: no
 * Description: Admissions: four steps as ruled rows and an enquiry form slot with a mailto fallback. Stage 2 expands this page.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'adm_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1 kc-h1--page"} -->
<h1 class="wp-block-heading kc-h1 kc-h1--page"><?php echo esc_html( kikitori_cohort_t( 'adm_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kikitori_cohort_t( 'adm_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kc-sec kc-sec--page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--page"><!-- wp:group {"className":"kc-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kc-narrow"><!-- wp:html -->
<ol class="kc-steps"><li><span class="kc-steps__n">1</span><span class="kc-steps__t"><?php echo esc_html( kikitori_cohort_t( 'adm_s1' ) ); ?></span><span class="kc-steps__d"><?php echo esc_html( kikitori_cohort_t( 'adm_s1d' ) ); ?></span></li><li><span class="kc-steps__n">2</span><span class="kc-steps__t"><?php echo esc_html( kikitori_cohort_t( 'adm_s2' ) ); ?></span><span class="kc-steps__d"><?php echo esc_html( kikitori_cohort_t( 'adm_s2d' ) ); ?></span></li><li><span class="kc-steps__n">3</span><span class="kc-steps__t"><?php echo esc_html( kikitori_cohort_t( 'adm_s3' ) ); ?></span><span class="kc-steps__d"><?php echo esc_html( kikitori_cohort_t( 'adm_s3d' ) ); ?></span></li><li><span class="kc-steps__n">4</span><span class="kc-steps__t"><?php echo esc_html( kikitori_cohort_t( 'adm_s4' ) ); ?></span><span class="kc-steps__d"><?php echo esc_html( kikitori_cohort_t( 'adm_s4d' ) ); ?></span></li></ol>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kikitori_cohort_t( 'adm_form_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'adm_form_p' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<div class="wp-block-buttons kc-btns"><div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kikitori-cohort.example?subject=<?php echo rawurlencode( kikitori_cohort_t( 'contact_subject' ) ); ?>"><?php echo esc_html( kikitori_cohort_t( 'contact_email' ) ); ?></a></div></div>
<?php
$kikitori_cohort_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $kikitori_cohort_fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
