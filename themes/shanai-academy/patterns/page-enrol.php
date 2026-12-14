<?php
/**
 * Title: Page: enrol
 * Slug: shanai-academy/page-enrol
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ruled split head, cohort date ledger, four ruled steps, the enrol form slot with a mailto fallback and an ink stage.
 */
?>
<!-- wp:group {"className":"sa-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-phead"><!-- wp:group {"className":"sa-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-phead__grid"><!-- wp:heading {"level":1,"className":"sa-phead__h"} -->
<h1 class="wp-block-heading sa-phead__h"><span class="sa-phead__l"><?php echo esc_html( shanai_academy_t( 'ph_enrol_l' ) ); ?></span><span class="sa-phead__rule"></span><span class="sa-phead__r"><?php echo esc_html( shanai_academy_t( 'ph_enrol_r' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-in sa-phead__lead","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-phead__lead"><!-- wp:paragraph {"className":"sa-lead sa-lead--dark"} -->
<p class="sa-lead sa-lead--dark"><?php echo esc_html( shanai_academy_t( 'lead_enrol' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-in sa-pshot","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-pshot"><!-- wp:group {"className":"sa-fig sa-fig--p","layout":{"type":"default"}} -->
<div class="wp-block-group sa-fig sa-fig--p"><!-- wp:image {"aspectRatio":"5/2","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"sa-frame"} -->
<figure class="wp-block-image size-full sa-frame"><img src="<?php echo shanai_academy_img( 'fees-pages.webp' ); ?>" alt="<?php echo shanai_academy_a( 'alt_p14' ); ?>" style="aspect-ratio:5/2;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sa-band8","layout":{"type":"default"}} -->
<div class="wp-block-group sa-band8"></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-badge sa-badge--md","layout":{"type":"default"}} -->
<div class="wp-block-group sa-badge sa-badge--md"><!-- wp:paragraph {"className":"sa-badge__n"} -->
<p class="sa-badge__n"><?php echo esc_html( shanai_academy_t( 'en_badge_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-badge__t"} -->
<p class="sa-badge__t"><?php echo esc_html( shanai_academy_t( 'en_badge_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-dates-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-dates-sec" id="cohorts"><!-- wp:group {"className":"sa-in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in"><!-- wp:group {"className":"sa-fees__head","layout":{"type":"default"}} -->
<div class="wp-block-group sa-fees__head"><!-- wp:heading {"level":2,"className":"sa-h2"} -->
<h2 class="wp-block-heading sa-h2"><?php echo esc_html( shanai_academy_t( 'en_dates_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-sub"} -->
<p class="sa-sub"><?php echo esc_html( shanai_academy_t( 'en_dates_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:table {"className":"sa-fees sa-dates"} -->
<figure class="wp-block-table sa-fees sa-dates"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( shanai_academy_t( 'en_th1' ) ); ?></th><th><?php echo esc_html( shanai_academy_t( 'en_th2' ) ); ?></th><th><?php echo esc_html( shanai_academy_t( 'en_th3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( shanai_academy_t( 'enr_d1_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'enr_d1_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'enr_d1_s' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'enr_d2_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'enr_d2_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'en_open' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'enr_d3_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'enr_d3_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'en_open' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:group {"className":"sa-dates__p","layout":{"type":"default"}} -->
<div class="wp-block-group sa-dates__p"><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'en_coh_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'en_coh_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'en_coh_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-sec--paper sa-steps-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-sec--paper sa-steps-sec" id="steps"><!-- wp:group {"className":"sa-in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in"><!-- wp:heading {"level":2,"className":"sa-h2"} -->
<h2 class="wp-block-heading sa-h2"><?php echo esc_html( shanai_academy_t( 'en_steps_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"sa-steps","layout":{"type":"default"}} -->
<div class="wp-block-group sa-steps"><!-- wp:group {"className":"sa-step","layout":{"type":"default"}} -->
<div class="wp-block-group sa-step"><!-- wp:paragraph {"className":"sa-step__n"} -->
<p class="sa-step__n"><?php echo esc_html( shanai_academy_t( 'en_s1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-step__b","layout":{"type":"default"}} -->
<div class="wp-block-group sa-step__b"><!-- wp:heading {"level":3,"className":"sa-h4"} -->
<h3 class="wp-block-heading sa-h4"><?php echo esc_html( shanai_academy_t( 'en_s1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'en_s1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-step","layout":{"type":"default"}} -->
<div class="wp-block-group sa-step"><!-- wp:paragraph {"className":"sa-step__n"} -->
<p class="sa-step__n"><?php echo esc_html( shanai_academy_t( 'en_s2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-step__b","layout":{"type":"default"}} -->
<div class="wp-block-group sa-step__b"><!-- wp:heading {"level":3,"className":"sa-h4"} -->
<h3 class="wp-block-heading sa-h4"><?php echo esc_html( shanai_academy_t( 'en_s2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'en_s2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-step","layout":{"type":"default"}} -->
<div class="wp-block-group sa-step"><!-- wp:paragraph {"className":"sa-step__n"} -->
<p class="sa-step__n"><?php echo esc_html( shanai_academy_t( 'en_s3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-step__b","layout":{"type":"default"}} -->
<div class="wp-block-group sa-step__b"><!-- wp:heading {"level":3,"className":"sa-h4"} -->
<h3 class="wp-block-heading sa-h4"><?php echo esc_html( shanai_academy_t( 'en_s3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'en_s3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-step","layout":{"type":"default"}} -->
<div class="wp-block-group sa-step"><!-- wp:paragraph {"className":"sa-step__n"} -->
<p class="sa-step__n"><?php echo esc_html( shanai_academy_t( 'en_s4_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-step__b","layout":{"type":"default"}} -->
<div class="wp-block-group sa-step__b"><!-- wp:heading {"level":3,"className":"sa-h4"} -->
<h3 class="wp-block-heading sa-h4"><?php echo esc_html( shanai_academy_t( 'en_s4_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'en_s4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sa-sub"} -->
<p class="sa-sub"><?php echo esc_html( shanai_academy_t( 'en_steps_after' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-contact","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-contact" id="request"><!-- wp:group {"className":"sa-in sa-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-in--760"><!-- wp:heading {"level":2,"className":"sa-h2"} -->
<h2 class="wp-block-heading sa-h2"><?php echo esc_html( shanai_academy_t( 'en_form_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-sub"} -->
<p class="sa-sub"><?php echo esc_html( shanai_academy_t( 'en_form_sub' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-contact__form","layout":{"type":"default"}} -->
<div class="wp-block-group sa-contact__form"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"sa-btns"} -->
<div class="wp-block-buttons sa-btns"><!-- wp:button {"className":"sa-pill"} -->
<div class="wp-block-button sa-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@shanai-academy.example?subject=<?php echo rawurlencode( shanai_academy_t( 'enrol_mail_subject' ) ); ?>"><?php echo esc_html( shanai_academy_t( 'enrol_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-stage-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-stage-sec"><!-- wp:group {"className":"sa-stage","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stage"><!-- wp:group {"className":"sa-stage__l","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stage__l"><!-- wp:paragraph {"className":"sa-eyebrow sa-eyebrow--mint"} -->
<p class="sa-eyebrow sa-eyebrow--mint"><?php echo esc_html( shanai_academy_t( 'en_bst_e' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sa-h3 sa-h3--w"} -->
<h3 class="wp-block-heading sa-h3 sa-h3--w"><?php echo esc_html( shanai_academy_t( 'en_bst_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-stage__p"} -->
<p class="sa-stage__p"><?php echo esc_html( shanai_academy_t( 'en_bst_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-stage__r sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stage__r sp-stagger"><!-- wp:group {"className":"sa-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sa-card__l"} -->
<p class="sa-card__l"><?php echo esc_html( shanai_academy_t( 'en_b1_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__p"} -->
<p class="sa-card__p"><?php echo esc_html( shanai_academy_t( 'en_b1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sa-card__l"} -->
<p class="sa-card__l"><?php echo esc_html( shanai_academy_t( 'en_b2_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__p"} -->
<p class="sa-card__p"><?php echo esc_html( shanai_academy_t( 'en_b2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-card sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sa-card__l"} -->
<p class="sa-card__l"><?php echo esc_html( shanai_academy_t( 'en_b3_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__p"} -->
<p class="sa-card__p"><?php echo esc_html( shanai_academy_t( 'en_b3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
