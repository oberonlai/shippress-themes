<?php
/**
 * Title: Home: blurred ground with framed room tiles
 * Slug: kurashi-clinic/front-rooms
 * Categories: kurashi-clinic
 * Keywords: clinic, rooms, tiles, parallax
 * Viewport Width: 1440
 * Description: The hero photograph returns blurred and slate-washed as a parallax ground behind seven framed square room tiles around an open centred title, with a centred statement and an outline button below.
 */
?>
<!-- wp:group {"className":"kc-rooms sp-parallax","tagName":"section","anchor":"rooms","align":"full","layout":{"type":"default"}} -->
<section id="rooms" class="wp-block-group alignfull kc-rooms sp-parallax"><!-- wp:html -->
<div class="kc-rooms__ground sp-parallax__layer" aria-hidden="true"></div>
<!-- /wp:html --><!-- wp:group {"className":"kc-rooms__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-rooms__in"><!-- wp:html -->
<div class="kc-grid sp-stagger">
<figure class="kc-tile sp-reveal sp-reveal--up"><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-02.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img02' ); ?>"/><span class="kc-tile__l"><span class="kc-tile__n"><?php echo esc_html( kurashi_clinic_t( 'room_1_n' ) ); ?></span><span class="kc-tile__d"><?php echo esc_html( kurashi_clinic_t( 'room_1_d' ) ); ?></span></span></a></figure>
<div class="kc-open"><h2><?php echo esc_html( kurashi_clinic_t( 'rooms_h' ) ); ?></h2><p class="kc-wordsub"><?php echo esc_html( kurashi_clinic_t( 'rooms_sub' ) ); ?></p></div>
<figure class="kc-tile sp-reveal sp-reveal--up"><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-03.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img03' ); ?>"/><span class="kc-tile__l"><span class="kc-tile__n"><?php echo esc_html( kurashi_clinic_t( 'room_2_n' ) ); ?></span><span class="kc-tile__d"><?php echo esc_html( kurashi_clinic_t( 'room_2_d' ) ); ?></span></span></a><span class="kc-new" aria-hidden="true"><span><?php echo esc_html( kurashi_clinic_t( 'room_new' ) ); ?></span></span></figure>
<figure class="kc-tile sp-reveal sp-reveal--up"><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-04.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img04' ); ?>"/><span class="kc-tile__l"><span class="kc-tile__n"><?php echo esc_html( kurashi_clinic_t( 'room_3_n' ) ); ?></span><span class="kc-tile__d"><?php echo esc_html( kurashi_clinic_t( 'room_3_d' ) ); ?></span></span></a></figure>
<figure class="kc-tile sp-reveal sp-reveal--up"><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-05.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img05' ); ?>"/><span class="kc-tile__l"><span class="kc-tile__n"><?php echo esc_html( kurashi_clinic_t( 'room_4_n' ) ); ?></span><span class="kc-tile__d"><?php echo esc_html( kurashi_clinic_t( 'room_4_d' ) ); ?></span></span></a></figure>
<figure class="kc-tile sp-reveal sp-reveal--up"><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-06.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img06' ); ?>"/><span class="kc-tile__l"><span class="kc-tile__n"><?php echo esc_html( kurashi_clinic_t( 'room_5_n' ) ); ?></span><span class="kc-tile__d"><?php echo esc_html( kurashi_clinic_t( 'room_5_d' ) ); ?></span></span></a></figure>
<figure class="kc-tile sp-reveal sp-reveal--up"><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-07.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img07' ); ?>"/><span class="kc-tile__l"><span class="kc-tile__n"><?php echo esc_html( kurashi_clinic_t( 'room_6_n' ) ); ?></span><span class="kc-tile__d"><?php echo esc_html( kurashi_clinic_t( 'room_6_d' ) ); ?></span></span></a></figure>
<figure class="kc-tile sp-reveal sp-reveal--up"><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><img src="<?php echo kurashi_clinic_img( 'img-08.webp' ); ?>" alt="<?php echo kurashi_clinic_a( 'alt_img08' ); ?>"/><span class="kc-tile__l"><span class="kc-tile__n"><?php echo esc_html( kurashi_clinic_t( 'room_7_n' ) ); ?></span><span class="kc-tile__d"><?php echo esc_html( kurashi_clinic_t( 'room_7_d' ) ); ?></span></span></a></figure>
</div>
<!-- /wp:html --><!-- wp:group {"className":"kc-statement","layout":{"type":"default"}} -->
<div class="wp-block-group kc-statement"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( kurashi_clinic_t( 'rooms_st_1' ) ); ?><br><?php echo esc_html( kurashi_clinic_t( 'rooms_st_2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-p"} -->
<p class="kc-p"><?php echo esc_html( kurashi_clinic_t( 'rooms_st_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-ghost"} -->
<p class="kc-ghost"><a href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'rooms_cta' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
