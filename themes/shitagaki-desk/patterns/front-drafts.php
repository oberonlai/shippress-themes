<?php
/**
 * Title: Home: marked drafts, staggered tiles
 * Slug: shitagaki-desk/front-drafts
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three case tiles in three sizes (16:10, 4:3, 3:2) on two staggered columns with hairline chips.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"drafts","className":"sd-sec sd-drafts","layout":{"type":"default"}} -->
<section id="drafts" class="wp-block-group alignfull sd-sec sd-drafts"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-open ","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open "><!-- wp:group {"className":"sd-open__l","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__l"><!-- wp:paragraph {"className":"sd-label"} -->
<p class="sd-label"><?php echo esc_html( shitagaki_desk_t( 'lab_drafts' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sd-vt"} -->
<h2 class="wp-block-heading sd-vt"><?php echo esc_html( shitagaki_desk_t( 'ttl_drafts' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-open__r","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__r"><!-- wp:html -->
<div class="sd-tiles sp-stagger"><article class="sd-tile sd-tile--l sp-reveal sp-reveal--up"><figure class="sd-tile__ph"><img src="<?php echo shitagaki_desk_img( 'case-school.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_case-school' ); ?>" width="1600" height="1000" loading="lazy"/></figure><div class="sd-tile__cap"><h3 class="sd-tile__t"><?php echo esc_html( shitagaki_desk_t( 'tile1_firm' ) ); ?></h3><span class="sd-tile__y"><?php echo esc_html( shitagaki_desk_t( 'tile1_year' ) ); ?></span></div><ul class="sd-chips"><li><?php echo esc_html( shitagaki_desk_t( 'tile1_c1' ) ); ?></li><li><?php echo esc_html( shitagaki_desk_t( 'tile1_c2' ) ); ?></li></ul><p class="sd-tile__x"><?php echo esc_html( shitagaki_desk_t( 'tile1_x' ) ); ?></p></article><article class="sd-tile sd-tile--m sp-reveal sp-reveal--up"><figure class="sd-tile__ph"><img src="<?php echo shitagaki_desk_img( 'case-housing.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_case-housing' ); ?>" width="1200" height="900" loading="lazy"/></figure><div class="sd-tile__cap"><h3 class="sd-tile__t"><?php echo esc_html( shitagaki_desk_t( 'tile2_firm' ) ); ?></h3><span class="sd-tile__y"><?php echo esc_html( shitagaki_desk_t( 'tile2_year' ) ); ?></span></div><ul class="sd-chips"><li><?php echo esc_html( shitagaki_desk_t( 'tile2_c1' ) ); ?></li><li><?php echo esc_html( shitagaki_desk_t( 'tile2_c2' ) ); ?></li></ul><p class="sd-tile__x"><?php echo esc_html( shitagaki_desk_t( 'tile2_x' ) ); ?></p></article><article class="sd-tile sd-tile--s sp-reveal sp-reveal--up"><figure class="sd-tile__ph"><img src="<?php echo shitagaki_desk_img( 'case-museum.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_case-museum' ); ?>" width="1200" height="800" loading="lazy"/></figure><div class="sd-tile__cap"><h3 class="sd-tile__t"><?php echo esc_html( shitagaki_desk_t( 'tile3_firm' ) ); ?></h3><span class="sd-tile__y"><?php echo esc_html( shitagaki_desk_t( 'tile3_year' ) ); ?></span></div><ul class="sd-chips"><li><?php echo esc_html( shitagaki_desk_t( 'tile3_c1' ) ); ?></li><li><?php echo esc_html( shitagaki_desk_t( 'tile3_c2' ) ); ?></li></ul><p class="sd-tile__x"><?php echo esc_html( shitagaki_desk_t( 'tile3_x' ) ); ?></p></article><div class="sd-tiles__note sp-reveal sp-reveal--up"><p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'tiles_note' ) ); ?></p></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
