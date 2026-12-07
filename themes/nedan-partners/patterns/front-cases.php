<?php
/**
 * Title: Home: proof, a sticky label with a parallax photo and ruled case rows
 * Slug: nedan-partners/front-cases
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: A sticky Latin label column with a parallax photo on the left and three ruled case rows with thumbnails on the right.
 */
?>
<!-- wp:group {"className":"np-cases","tagName":"section","anchor":"cases","align":"full","layout":{"type":"default"}} -->
<section id="cases" class="wp-block-group alignfull np-cases">
<!-- wp:group {"className":"np-wrap np-cases__grid","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-cases__grid"><!-- wp:group {"className":"np-cases__label","layout":{"type":"default"}} -->
<div class="wp-block-group np-cases__label"><!-- wp:paragraph {"className":"np-label"} -->
<p class="np-label"><?php echo esc_html( nedan_partners_t( 'cs_label' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"np-cases__c1 sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group np-cases__c1 sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-photo"} -->
<figure class="wp-block-image size-full np-photo"><img src="<?php echo nedan_partners_img( 'c1.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_c1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-cases__body","layout":{"type":"default"}} -->
<div class="wp-block-group np-cases__body"><!-- wp:paragraph {"className":"np-intro"} -->
<p class="np-intro"><?php echo esc_html( nedan_partners_t( 'cs_intro' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"np-cases__rows sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group np-cases__rows sp-stagger"><!-- wp:group {"className":"np-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group np-case sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-case__img"} -->
<figure class="wp-block-image size-full np-case__img"><img src="<?php echo nedan_partners_img( 'c2.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_c2' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"np-case__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-case__txt"><!-- wp:html -->
<p class="np-chip"><?php echo esc_html( nedan_partners_t( 'cs0_chip' ) ); ?></p>
<!-- /wp:html -->
<!-- wp:heading {"level":3,"className":"np-case__h"} -->
<h3 class="wp-block-heading np-case__h"><?php echo esc_html( nedan_partners_t( 'cs0_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-case__p"} -->
<p class="np-case__p"><?php echo esc_html( nedan_partners_t( 'cs0_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-arrow"} -->
<p class="np-arrow"><a href="<?php echo nedan_partners_url( '/cases/' ); ?>"><?php echo esc_html( nedan_partners_t( 'cs_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"np-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group np-case sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-case__img"} -->
<figure class="wp-block-image size-full np-case__img"><img src="<?php echo nedan_partners_img( 'c3.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_c3' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"np-case__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-case__txt"><!-- wp:html -->
<p class="np-chip"><?php echo esc_html( nedan_partners_t( 'cs1_chip' ) ); ?></p>
<!-- /wp:html -->
<!-- wp:heading {"level":3,"className":"np-case__h"} -->
<h3 class="wp-block-heading np-case__h"><?php echo esc_html( nedan_partners_t( 'cs1_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-case__p"} -->
<p class="np-case__p"><?php echo esc_html( nedan_partners_t( 'cs1_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-arrow"} -->
<p class="np-arrow"><a href="<?php echo nedan_partners_url( '/cases/' ); ?>"><?php echo esc_html( nedan_partners_t( 'cs_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"np-case sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group np-case sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"np-case__img"} -->
<figure class="wp-block-image size-full np-case__img"><img src="<?php echo nedan_partners_img( 'c4.webp' ); ?>" alt="<?php echo nedan_partners_a( 'alt_c4' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"np-case__txt","layout":{"type":"default"}} -->
<div class="wp-block-group np-case__txt"><!-- wp:html -->
<p class="np-chip"><?php echo esc_html( nedan_partners_t( 'cs2_chip' ) ); ?></p>
<!-- /wp:html -->
<!-- wp:heading {"level":3,"className":"np-case__h"} -->
<h3 class="wp-block-heading np-case__h"><?php echo esc_html( nedan_partners_t( 'cs2_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-case__p"} -->
<p class="np-case__p"><?php echo esc_html( nedan_partners_t( 'cs2_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"np-arrow"} -->
<p class="np-arrow"><a href="<?php echo nedan_partners_url( '/cases/' ); ?>"><?php echo esc_html( nedan_partners_t( 'cs_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
