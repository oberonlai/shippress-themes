<?php
/**
 * Title: Home: journal feed around a vertical headline
 * Slug: kurashi-clinic/front-stories
 * Categories: kurashi-clinic
 * Keywords: clinic, stories, journal
 * Viewport Width: 1440
 * Description: A two-tone half rule, then two feed columns either side of a vertical centre headline: three story items with 4:3 photographs and a framed therapist's note, and a centred button.
 */
?>
<!-- wp:html -->
<div class="kc-half sp-reveal sp-reveal--wipe" aria-hidden="true"><span class="kc-half__l"></span><span class="kc-half__r"></span></div>
<!-- /wp:html --><!-- wp:group {"className":"kc-stories","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-stories"><!-- wp:group {"className":"kc-stories__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-stories__in"><!-- wp:html -->
<div class="kc-feed"><div class="kc-feed__col sp-stagger">
<!-- wp:html -->
<div class="kc-item sp-reveal sp-reveal--up"><div class="kc-item__x"><p class="kc-item__m"><?php echo esc_html( kurashi_clinic_t( 'st_1_m' ) ); ?></p><p class="kc-item__t"><?php echo esc_html( kurashi_clinic_t( 'st_1_t' ) ); ?></p><p class="kc-item__w"><?php echo esc_html( kurashi_clinic_t( 'st_1_w' ) ); ?></p></div><figure class="kc-item__ph"><img src="<?php echo kurashi_clinic_img( 'img-15.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img15' ); ?>"/></figure></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="kc-item sp-reveal sp-reveal--up"><div class="kc-item__x"><p class="kc-item__m"><?php echo esc_html( kurashi_clinic_t( 'st_2_m' ) ); ?></p><p class="kc-item__t"><?php echo esc_html( kurashi_clinic_t( 'st_2_t' ) ); ?></p><p class="kc-item__w"><?php echo esc_html( kurashi_clinic_t( 'st_2_w' ) ); ?></p></div><figure class="kc-item__ph"><img src="<?php echo kurashi_clinic_img( 'img-16.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img16' ); ?>"/></figure></div>
<!-- /wp:html -->
</div><h2 class="kc-feed__h"><?php echo kurashi_clinic_lines( 'st_h' ); ?></h2><div class="kc-feed__col sp-stagger">
<!-- wp:html -->
<div class="kc-item sp-reveal sp-reveal--up"><div class="kc-item__x"><p class="kc-item__m"><?php echo esc_html( kurashi_clinic_t( 'st_3_m' ) ); ?></p><p class="kc-item__t"><?php echo esc_html( kurashi_clinic_t( 'st_3_t' ) ); ?></p><p class="kc-item__w"><?php echo esc_html( kurashi_clinic_t( 'st_3_w' ) ); ?></p></div><figure class="kc-item__ph"><img src="<?php echo kurashi_clinic_img( 'img-17.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img17' ); ?>"/></figure></div>
<!-- /wp:html -->
<div class="kc-item sp-reveal sp-reveal--up"><div class="kc-item__x"><p class="kc-item__m"><?php echo esc_html( kurashi_clinic_t( 'st_note_c' ) ); ?></p></div><blockquote class="kc-note"><p><?php echo esc_html( kurashi_clinic_t( 'st_note_q' ) ); ?></p></blockquote></div>
</div></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"kc-sub kc-stories__disc","align":"center"} -->
<p class="kc-sub kc-stories__disc has-text-align-center"><?php echo esc_html( kurashi_clinic_t( 'st_disclaimer' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-stories__more"} -->
<p class="kc-stories__more"><a href="<?php echo kurashi_clinic_url( '/stories/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'st_cta' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
