<?php
/**
 * Title: Page: Contact
 * Slug: kasetsu-cohort/page-contact
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Head with photo window, steps, text sections and the form slot.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'contact_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display-l","className":"kc-h1d"} -->
<h1 class="wp-block-heading kc-h1d has-display-l-font-size"><?php echo esc_html( kasetsu_cohort_t( 'contact_h1' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-lead kc-lead--dark"} -->
<p class="kc-lead kc-lead--dark"><?php echo esc_html( kasetsu_cohort_t( 'contact_lead' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-in kc-in--win","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-in--win"><!-- wp:group {"className":"kc-hwin","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hwin"><!-- wp:image {"aspectRatio":"2.2/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"kc-hwin__img"} -->
<figure class="wp-block-image size-full kc-hwin__img"><img src="<?php echo kasetsu_cohort_img( 'contact-door.webp' ); ?>" alt="<?php echo kasetsu_cohort_a( 'alt_p18' ); ?>" style="aspect-ratio:2.2/1;object-fit:cover"/></figure>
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
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'contact_s0_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'contact_s0_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'contact_s0_p2' ) ); ?></p>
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
<h2 class="wp-block-heading kc-h2 kc-pg__h has-display-m-font-size"><?php echo esc_html( kasetsu_cohort_t( 'contact_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kc-pg__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pg__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kasetsu_cohort_t( 'contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-sec--tint","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-sec--tint" id="form"><!-- wp:group {"className":"kc-in kc-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-in--760"><!-- wp:group {"className":"kc-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group kc-formbox"><!-- wp:heading {"level":3,"className":"kc-h4"} -->
<h3 class="wp-block-heading kc-h4"><?php echo esc_html( kasetsu_cohort_t( 'contact_form_h' ) ); ?></h3>
<!-- /wp:heading -->
<?php
ob_start(); ?>
<div class="wp-block-buttons kc-btns"><div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kasetsu-cohort.example?subject=<?php echo rawurlencode( kasetsu_cohort_t( 'forms_mail_subject_c' ) ); ?>"><?php echo esc_html( kasetsu_cohort_t( 'forms_contact_fallback' ) ); ?></a></div></div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
