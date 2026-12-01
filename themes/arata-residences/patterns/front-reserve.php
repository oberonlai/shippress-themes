<?php
/**
 * Title: Home: reserve a run of rooms
 * Slug: arata-residences/front-reserve
 * Categories: arata-residences
 * Keywords: hotel, crew, booking, run of rooms
 * Viewport Width: 1440
 * Description: On white, prose that says how a crew reserves a run of rooms in four plain sentences, a mailto button and the night desk number beside a booking-desk photograph.
 */
?>
<!-- wp:group {"className":"ar-reserve","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section id="reserve" class="wp-block-group alignfull ar-reserve"><!-- wp:group {"className":"ar-wide ar-reserve__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-reserve__grid"><!-- wp:group {"className":"ar-reserve__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-reserve__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'res_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:list {"ordered":true,"className":"ar-steps"} -->
<ol class="wp-block-list ar-steps"><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'res_s1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'res_s2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'res_s3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'res_s4' ) ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --><!-- wp:paragraph {"className":"ar-note"} -->
<p class="ar-note"><?php echo esc_html( arata_residences_t( 'res_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ar-reserve__btns"} -->
<div class="wp-block-buttons ar-reserve__btns"><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( arata_residences_t( 'res_mailto' ) ); ?>"><?php echo esc_html( arata_residences_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"ar-phone"} -->
<p class="ar-phone"><a href="<?php echo esc_url( arata_residences_t( 'tel_href' ) ); ?>"><?php echo esc_html( arata_residences_t( 'res_phone' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-reserve__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-reserve__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--43"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--43"><img src="<?php echo arata_residences_img( 'img-09-desk.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img09' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
