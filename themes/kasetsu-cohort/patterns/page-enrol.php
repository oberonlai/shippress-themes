<?php
/**
 * Title: Page: Enrol
 * Slug: kasetsu-cohort/page-enrol
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Head with photo window, steps, text sections and the form slot.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'enrol_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display-l","className":"kc-h1d"} -->
<h1 class="wp-block-heading kc-h1d has-display-l-font-size"><?php echo esc_html( kasetsu_cohort_t( 'enrol_h1' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-lead kc-lead--dark"} -->
<p class="kc-lead kc-lead--dark"><?php echo esc_html( kasetsu_cohort_t( 'enrol_lead' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-in kc-in--win","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-in--win"><!-- wp:group {"className":"kc-hwin","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hwin"><!-- wp:image {"aspectRatio":"2.2/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-hwin__img"} -->
<figure class="wp-block-image size-full kc-hwin__img"><img src="<?php echo kasetsu_cohort_img( 'founder-desk.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p14' ); ?>" style="aspect-ratio:2.2/1;object-fit:cover"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'enrol_s0_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s0_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s0_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-day kc-day--steps","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-day kc-day--steps"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-figs kc-figs--4 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kc-figs kc-figs--4 sp-stagger"><!-- wp:group {"className":"kc-fig kc-step","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fig kc-step"><!-- wp:paragraph {"className":"kc-fig__n kc-fig__n--t"} -->
<p class="kc-fig__n kc-fig__n--t"><?php echo esc_html( kasetsu_cohort_t( 'enrol_st1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-fig__l"} -->
<p class="kc-fig__l"><?php echo esc_html( kasetsu_cohort_t( 'en_s1' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-fig kc-step","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fig kc-step"><!-- wp:paragraph {"className":"kc-fig__n kc-fig__n--t"} -->
<p class="kc-fig__n kc-fig__n--t"><?php echo esc_html( kasetsu_cohort_t( 'enrol_st2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-fig__l"} -->
<p class="kc-fig__l"><?php echo esc_html( kasetsu_cohort_t( 'en_s2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-fig kc-step","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fig kc-step"><!-- wp:paragraph {"className":"kc-fig__n kc-fig__n--t"} -->
<p class="kc-fig__n kc-fig__n--t"><?php echo esc_html( kasetsu_cohort_t( 'enrol_st3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-fig__l"} -->
<p class="kc-fig__l"><?php echo esc_html( kasetsu_cohort_t( 'en_s3' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-fig kc-step","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fig kc-step"><!-- wp:paragraph {"className":"kc-fig__n kc-fig__n--t"} -->
<p class="kc-fig__n kc-fig__n--t"><?php echo esc_html( kasetsu_cohort_t( 'enrol_st4' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-fig__l"} -->
<p class="kc-fig__l"><?php echo esc_html( kasetsu_cohort_t( 'en_s4' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-sec--tint","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--tint" id="steps"><!-- wp:group {"className":"kc-in kc-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-in--760"><!-- wp:group {"className":"kc-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group kc-formbox"><!-- wp:heading {"level":3,"className":"kc-h4"} -->
<h3 class="wp-block-heading kc-h4"><?php echo esc_html( kasetsu_cohort_t( 'enrol_form_h' ) ); ?></h3>
<!-- /wp:heading -->
<?php
ob_start(); ?>
<div class="wp-block-buttons kc-btns"><div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kasetsu-cohort.example?subject=<?php echo rawurlencode( kasetsu_cohort_t( 'forms_enrol_subject' ) ); ?>"><?php echo esc_html( kasetsu_cohort_t( 'forms_enrol_fallback' ) ); ?></a></div></div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg kc-sec--tint","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg kc-sec--tint"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg kc-sec--tint","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg kc-sec--tint"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-pg kc-sec--tint","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-pg kc-sec--tint"><!-- wp:group {"className":"kc-in kc-pg__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pg__in"><!-- wp:heading {"level":2,"fontSize":"display-m","className":"kc-h2 kc-pg__h"} -->
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'enrol_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
