<?php
/**
 * Title: Home: letter from the desk
 * Slug: shitagaki-desk/front-letter
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Vertical-label opener, a three-paragraph letter at the 34% offset and a staggered 4:5 portrait photo.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"letter","className":"sd-sec sd-letter-sec","layout":{"type":"default"}} -->
<section id="letter" class="wp-block-group alignfull sd-sec sd-letter-sec"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-open sd-open--off","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open sd-open--off"><!-- wp:group {"className":"sd-open__l","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__l"><!-- wp:paragraph {"className":"sd-label"} -->
<p class="sd-label"><?php echo esc_html( shitagaki_desk_t( 'lab_letter' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sd-vt"} -->
<h2 class="wp-block-heading sd-vt"><?php echo esc_html( shitagaki_desk_t( 'ttl_letter' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-open__r","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__r"><!-- wp:group {"className":"sd-letter","layout":{"type":"default"}} -->
<div class="wp-block-group sd-letter"><!-- wp:group {"className":"sd-letter__txt sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sd-letter__txt sp-stagger"><!-- wp:paragraph {"className":"sd-body sp-reveal sp-reveal--up"} -->
<p class="sd-body sp-reveal sp-reveal--up"><?php echo esc_html( shitagaki_desk_t( 'letter_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sd-body sp-reveal sp-reveal--up"} -->
<p class="sd-body sp-reveal sp-reveal--up"><?php echo esc_html( shitagaki_desk_t( 'letter_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sd-body sp-reveal sp-reveal--up"} -->
<p class="sd-body sp-reveal sp-reveal--up"><?php echo esc_html( shitagaki_desk_t( 'letter_p3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sd-sign sp-reveal sp-reveal--up"} -->
<p class="sd-sign sp-reveal sp-reveal--up"><?php echo esc_html( shitagaki_desk_t( 'letter_sign' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="sd-portrait sp-reveal sp-reveal--up"><img src="<?php echo shitagaki_desk_img( 'desk-writer.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_desk-writer' ); ?>" width="800" height="1000" loading="lazy"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
