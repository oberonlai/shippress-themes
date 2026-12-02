<?php
/**
 * Title: Front: selected identities case wall
 * Slug: iroha-identity/front-work
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Home case wall: four identities in an asymmetric masonry with dot pairs, lowercase names and tag rows
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"work","className":"ii-sec ii-work","layout":{"type":"default"}} -->
<section id="work" class="wp-block-group alignfull ii-sec ii-work"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:group {"className":"ii-work__head","layout":{"type":"default"}} -->
<div class="wp-block-group ii-work__head"><!-- wp:heading {"level":2,"className":"ii-h2"} -->
<h2 class="wp-block-heading ii-h2"><?php echo esc_html( iroha_identity_t( 'work_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/work/' ); ?>"><?php echo esc_html( iroha_identity_t( 'work_all' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-masonry","layout":{"type":"default"}} -->
<div class="wp-block-group ii-masonry"><!-- wp:group {"className":"ii-case ii-case--a sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-case ii-case--a sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ii-case__img"} -->
<figure class="wp-block-image size-full ii-case__img"><img src="<?php echo iroha_identity_img( 'img-04.webp' ); ?>" alt="<?php echo iroha_identity_a( 'alt_img04' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:html -->
<p class="ii-dots ii-dots--lowtide" aria-hidden="true"><span class="ii-dot"></span><span class="ii-dot"></span></p>
<!-- /wp:html -->

<!-- wp:group {"className":"ii-case__name sp-reveal sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group ii-case__name sp-reveal sp-reveal--wipe"><!-- wp:heading {"level":3,"className":"ii-case__h"} -->
<h3 class="wp-block-heading ii-case__h"><?php echo esc_html( iroha_identity_t( 'case_lowtide' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ii-case__sector"} -->
<p class="ii-case__sector"><?php echo esc_html( iroha_identity_t( 'case_lowtide_sector' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<p class="ii-tags"><span><?php echo esc_html( iroha_identity_t( 'tag_naming' ) ); ?></span><span><?php echo esc_html( iroha_identity_t( 'tag_mark' ) ); ?></span><span><?php echo esc_html( iroha_identity_t( 'tag_system' ) ); ?></span></p>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"ii-case__result"} -->
<p class="ii-case__result"><?php echo esc_html( iroha_identity_t( 'case_lowtide_result' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/work-lowtide/' ); ?>"><?php echo esc_html( iroha_identity_t( 'case_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-case ii-case--b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-case ii-case--b sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ii-case__img"} -->
<figure class="wp-block-image size-full ii-case__img"><img src="<?php echo iroha_identity_img( 'img-05.webp' ); ?>" alt="<?php echo iroha_identity_a( 'alt_img05' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:html -->
<p class="ii-dots ii-dots--okra-press" aria-hidden="true"><span class="ii-dot"></span><span class="ii-dot"></span></p>
<!-- /wp:html -->

<!-- wp:group {"className":"ii-case__name sp-reveal sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group ii-case__name sp-reveal sp-reveal--wipe"><!-- wp:heading {"level":3,"className":"ii-case__h"} -->
<h3 class="wp-block-heading ii-case__h"><?php echo esc_html( iroha_identity_t( 'case_okra_press' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ii-case__sector"} -->
<p class="ii-case__sector"><?php echo esc_html( iroha_identity_t( 'case_okra_press_sector' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<p class="ii-tags"><span><?php echo esc_html( iroha_identity_t( 'tag_mark' ) ); ?></span><span><?php echo esc_html( iroha_identity_t( 'tag_system' ) ); ?></span><span><?php echo esc_html( iroha_identity_t( 'tag_print' ) ); ?></span></p>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"ii-case__result"} -->
<p class="ii-case__result"><?php echo esc_html( iroha_identity_t( 'case_okra_press_result' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/work-okra-press/' ); ?>"><?php echo esc_html( iroha_identity_t( 'case_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-case ii-case--c sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-case ii-case--c sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"1/1","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ii-case__img"} -->
<figure class="wp-block-image size-full ii-case__img"><img src="<?php echo iroha_identity_img( 'img-06.webp' ); ?>" alt="<?php echo iroha_identity_a( 'alt_img06' ); ?>" style="aspect-ratio:1/1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:html -->
<p class="ii-dots ii-dots--marrow-and-kiln" aria-hidden="true"><span class="ii-dot"></span><span class="ii-dot"></span></p>
<!-- /wp:html -->

<!-- wp:group {"className":"ii-case__name sp-reveal sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group ii-case__name sp-reveal sp-reveal--wipe"><!-- wp:heading {"level":3,"className":"ii-case__h"} -->
<h3 class="wp-block-heading ii-case__h"><?php echo esc_html( iroha_identity_t( 'case_marrow_and_kiln' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ii-case__sector"} -->
<p class="ii-case__sector"><?php echo esc_html( iroha_identity_t( 'case_marrow_and_kiln_sector' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<p class="ii-tags"><span><?php echo esc_html( iroha_identity_t( 'tag_naming' ) ); ?></span><span><?php echo esc_html( iroha_identity_t( 'tag_mark' ) ); ?></span><span><?php echo esc_html( iroha_identity_t( 'tag_print' ) ); ?></span></p>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"ii-case__result"} -->
<p class="ii-case__result"><?php echo esc_html( iroha_identity_t( 'case_marrow_and_kiln_result' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/work-marrow-and-kiln/' ); ?>"><?php echo esc_html( iroha_identity_t( 'case_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-case ii-case--d sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-case ii-case--d sp-reveal sp-reveal--up"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ii-case__img"} -->
<figure class="wp-block-image size-full ii-case__img"><img src="<?php echo iroha_identity_img( 'img-07.webp' ); ?>" alt="<?php echo iroha_identity_a( 'alt_img07' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:html -->
<p class="ii-dots ii-dots--norrow-water" aria-hidden="true"><span class="ii-dot"></span><span class="ii-dot"></span></p>
<!-- /wp:html -->

<!-- wp:group {"className":"ii-case__name sp-reveal sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group ii-case__name sp-reveal sp-reveal--wipe"><!-- wp:heading {"level":3,"className":"ii-case__h"} -->
<h3 class="wp-block-heading ii-case__h"><?php echo esc_html( iroha_identity_t( 'case_norrow_water' ) ); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ii-case__sector"} -->
<p class="ii-case__sector"><?php echo esc_html( iroha_identity_t( 'case_norrow_water_sector' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<p class="ii-tags"><span><?php echo esc_html( iroha_identity_t( 'tag_system' ) ); ?></span><span><?php echo esc_html( iroha_identity_t( 'tag_print' ) ); ?></span><span><?php echo esc_html( iroha_identity_t( 'tag_wayfinding' ) ); ?></span></p>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"ii-case__result"} -->
<p class="ii-case__result"><?php echo esc_html( iroha_identity_t( 'case_norrow_water_result' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/work-norrow-water/' ); ?>"><?php echo esc_html( iroha_identity_t( 'case_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
