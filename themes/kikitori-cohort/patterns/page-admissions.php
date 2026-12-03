<?php
/**
 * Title: Page: admissions
 * Slug: kikitori-cohort/page-admissions
 * Categories: kikitori-cohort
 * Keywords: admissions
 * Viewport Width: 1440
 * Inserter: no
 * Description: Admissions: framed window with a four-step sheet, four numbered steps, common questions as details, and an enquiry form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"kc-hero kc-hero--page kc-hero--wide","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group kc-hero kc-hero--page kc-hero--wide"><!-- wp:group {"className":"kc-frame sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kc-frame sp-parallax"><!-- wp:html -->
<figure class="kc-frame__fig"><img src="<?php echo kikitori_cohort_img( 'p15.webp' ); ?>" alt="<?php echo kikitori_cohort_a( 'alt_p15' ); ?>" width="1280" height="720" fetchpriority="high"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-sheet kc-sheet--key","layout":{"type":"default"}} -->
<div class="wp-block-group kc-sheet kc-sheet--key"><!-- wp:html -->
<p class="kc-sheet__n"><span class="kc-sheet__num sp-count">4</span> <span class="kc-sheet__u"><?php echo esc_html( kikitori_cohort_t( 'pg_adm_unit' ) ); ?></span></p><ul class="kc-keys"><li><b>1</b><span><?php echo esc_html( kikitori_cohort_t( 'adm_c1' ) ); ?></span></li><li><b>2</b><span><?php echo esc_html( kikitori_cohort_t( 'adm_c2' ) ); ?></span></li><li><b>3</b><span><?php echo esc_html( kikitori_cohort_t( 'adm_c3' ) ); ?></span></li><li><b>4</b><span><?php echo esc_html( kikitori_cohort_t( 'adm_c4' ) ); ?></span></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-hero__text kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__text kc-wide"><!-- wp:group {"className":"kc-hero__l","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__l"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'wm' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1"} -->
<h1 class="wp-block-heading kc-h1"><?php echo esc_html( kikitori_cohort_t( 'pg_admissions_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-hero__r","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__r"><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kikitori_cohort_t( 'pg_admissions_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kc-sec kc-sec--page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group kc-sec kc-sec--page"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:html -->
<ol class="kc-steps kc-steps--long"><li><p class="kc-num kc-num--w sp-reveal sp-reveal--wipe" role="img" aria-label="<?php echo kikitori_cohort_a( 'adm_s1_aria' ); ?>"><span class="kc-num__a" aria-hidden="true">0</span><span class="kc-num__b" aria-hidden="true">1</span></p><div class="kc-steps__b"><h3 class="kc-h3"><?php echo esc_html( kikitori_cohort_t( 'adm_s1' ) ); ?></h3><p class="kc-steps__d"><?php echo esc_html( kikitori_cohort_t( 'adm_s1d' ) ); ?></p></div></li><li><p class="kc-num kc-num--w sp-reveal sp-reveal--wipe" role="img" aria-label="<?php echo kikitori_cohort_a( 'adm_s2_aria' ); ?>"><span class="kc-num__a" aria-hidden="true">0</span><span class="kc-num__b" aria-hidden="true">2</span></p><div class="kc-steps__b"><h3 class="kc-h3"><?php echo esc_html( kikitori_cohort_t( 'adm_s2' ) ); ?></h3><p class="kc-steps__d"><?php echo esc_html( kikitori_cohort_t( 'adm_s2d' ) ); ?></p></div></li><li><p class="kc-num kc-num--w sp-reveal sp-reveal--wipe" role="img" aria-label="<?php echo kikitori_cohort_a( 'adm_s3_aria' ); ?>"><span class="kc-num__a" aria-hidden="true">0</span><span class="kc-num__b" aria-hidden="true">3</span></p><div class="kc-steps__b"><h3 class="kc-h3"><?php echo esc_html( kikitori_cohort_t( 'adm_s3' ) ); ?></h3><p class="kc-steps__d"><?php echo esc_html( kikitori_cohort_t( 'adm_s3d' ) ); ?></p></div></li><li><p class="kc-num kc-num--w sp-reveal sp-reveal--wipe" role="img" aria-label="<?php echo kikitori_cohort_a( 'adm_s4_aria' ); ?>"><span class="kc-num__a" aria-hidden="true">0</span><span class="kc-num__b" aria-hidden="true">4</span></p><div class="kc-steps__b"><h3 class="kc-h3"><?php echo esc_html( kikitori_cohort_t( 'adm_s4' ) ); ?></h3><p class="kc-steps__d"><?php echo esc_html( kikitori_cohort_t( 'adm_s4d' ) ); ?></p></div></li></ol>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kc-sec kc-sec--page kc-faq","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group kc-sec kc-sec--page kc-faq"><!-- wp:group {"className":"kc-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kc-narrow"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kikitori_cohort_t( 'adm_faq_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:details {"className":"kc-q"} -->
<details class="wp-block-details kc-q"><summary><?php echo esc_html( kikitori_cohort_t( 'adm_q1_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( kikitori_cohort_t( 'adm_q1_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"kc-q"} -->
<details class="wp-block-details kc-q"><summary><?php echo esc_html( kikitori_cohort_t( 'adm_q2_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( kikitori_cohort_t( 'adm_q2_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"kc-q"} -->
<details class="wp-block-details kc-q"><summary><?php echo esc_html( kikitori_cohort_t( 'adm_q3_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( kikitori_cohort_t( 'adm_q3_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"kc-q"} -->
<details class="wp-block-details kc-q"><summary><?php echo esc_html( kikitori_cohort_t( 'adm_q4_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( kikitori_cohort_t( 'adm_q4_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"kc-q"} -->
<details class="wp-block-details kc-q"><summary><?php echo esc_html( kikitori_cohort_t( 'adm_q5_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( kikitori_cohort_t( 'adm_q5_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kc-sec kc-sec--page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group kc-sec kc-sec--page"><!-- wp:group {"className":"kc-narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kc-narrow"><!-- wp:heading {"level":2,"className":"kc-h2","anchor":"enquiry"} -->
<h2 id="enquiry" class="wp-block-heading kc-h2"><?php echo esc_html( kikitori_cohort_t( 'adm_form_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kikitori_cohort_t( 'adm_form_p' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<div class="wp-block-buttons kc-btns"><div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kikitori-cohort.example?subject=<?php echo rawurlencode( kikitori_cohort_t( 'contact_subject' ) ); ?>"><?php echo esc_html( kikitori_cohort_t( 'contact_email' ) ); ?></a></div></div>
<?php
$kikitori_cohort_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $kikitori_cohort_fallback ) );
?><!-- wp:group {"className":"kc-split__cta","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__cta"><!-- wp:buttons {"className":"kc-btns"} -->
<div class="wp-block-buttons kc-btns"><!-- wp:button {"className":"kc-pill"} -->
<div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="#enquiry"><?php echo esc_html( kikitori_cohort_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
