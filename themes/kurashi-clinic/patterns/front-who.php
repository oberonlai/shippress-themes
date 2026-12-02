<?php
/**
 * Title: Home: who we see, edge-to-edge photo columns
 * Slug: kurashi-clinic/front-who
 * Categories: kurashi-clinic
 * Keywords: clinic, referrals, photo columns
 * Viewport Width: 1440
 * Description: Five full-bleed photo columns with white 1px dividers, a vertical caption each and a faded section word over the first columns; hover turns a scrim slate.
 */
?>
<!-- wp:group {"className":"kc-who","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-who"><!-- wp:html -->
<div class="kc-who__cols">
<a class="kc-col" href="<?php echo kurashi_clinic_url( '/who-we-see/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-09.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img09' ); ?>"/><span class="kc-col__v"><?php echo esc_html( kurashi_clinic_t( 'who_1_t' ) ); ?></span><span class="kc-col__line"><?php echo esc_html( kurashi_clinic_t( 'who_1_x' ) ); ?></span></a>
<a class="kc-col" href="<?php echo kurashi_clinic_url( '/who-we-see/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-10.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img10' ); ?>"/><span class="kc-col__v"><?php echo esc_html( kurashi_clinic_t( 'who_2_t' ) ); ?></span><span class="kc-col__line"><?php echo esc_html( kurashi_clinic_t( 'who_2_x' ) ); ?></span></a>
<a class="kc-col" href="<?php echo kurashi_clinic_url( '/who-we-see/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-11.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img11' ); ?>"/><span class="kc-col__v"><?php echo esc_html( kurashi_clinic_t( 'who_3_t' ) ); ?></span><span class="kc-col__line"><?php echo esc_html( kurashi_clinic_t( 'who_3_x' ) ); ?></span></a>
<a class="kc-col" href="<?php echo kurashi_clinic_url( '/who-we-see/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-12.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img12' ); ?>"/><span class="kc-col__v"><?php echo esc_html( kurashi_clinic_t( 'who_4_t' ) ); ?></span><span class="kc-col__line"><?php echo esc_html( kurashi_clinic_t( 'who_4_x' ) ); ?></span></a>
<a class="kc-col" href="<?php echo kurashi_clinic_url( '/who-we-see/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-13.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img13' ); ?>"/><span class="kc-col__v"><?php echo esc_html( kurashi_clinic_t( 'who_5_t' ) ); ?></span><span class="kc-col__line"><?php echo esc_html( kurashi_clinic_t( 'who_5_x' ) ); ?></span></a>
<div class="kc-who__word"><h2><?php echo esc_html( kurashi_clinic_t( 'who_h' ) ); ?></h2><p><?php echo esc_html( kurashi_clinic_t( 'who_sub' ) ); ?></p></div>
</div>
<!-- /wp:html --><!-- wp:paragraph {"className":"kc-who__note"} -->
<p class="kc-who__note"><?php echo esc_html( kurashi_clinic_t( 'who_note' ) ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
