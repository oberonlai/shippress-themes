<?php
/**
 * Title: Front: the studio and its people
 * Slug: iroha-identity/front-studio
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Home studio photo, text and a ruled list of seven people
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-studio","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-studio"><!-- wp:group {"className":"ii-wrap ii-split ii-split--img","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap ii-split ii-split--img"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ii-studio__img"} -->
<figure class="wp-block-image size-full ii-studio__img"><img src="<?php echo iroha_identity_img( 'img-09.webp' ); ?>" alt="<?php echo iroha_identity_a( 'alt_img09' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"ii-studio__text","layout":{"type":"default"}} -->
<div class="wp-block-group ii-studio__text"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'studio_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"ii-h2"} -->
<h2 class="wp-block-heading ii-h2"><?php echo esc_html( iroha_identity_t( 'studio_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'studio_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'studio_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<ul class="ii-people"><li class="ii-people__row"><span class="ii-people__name"><?php echo esc_html( iroha_identity_t( 'person_1' ) ); ?></span><span class="ii-people__role"><?php echo esc_html( iroha_identity_t( 'person_1_role' ) ); ?></span></li><li class="ii-people__row"><span class="ii-people__name"><?php echo esc_html( iroha_identity_t( 'person_2' ) ); ?></span><span class="ii-people__role"><?php echo esc_html( iroha_identity_t( 'person_2_role' ) ); ?></span></li><li class="ii-people__row"><span class="ii-people__name"><?php echo esc_html( iroha_identity_t( 'person_3' ) ); ?></span><span class="ii-people__role"><?php echo esc_html( iroha_identity_t( 'person_3_role' ) ); ?></span></li><li class="ii-people__row"><span class="ii-people__name"><?php echo esc_html( iroha_identity_t( 'person_4' ) ); ?></span><span class="ii-people__role"><?php echo esc_html( iroha_identity_t( 'person_4_role' ) ); ?></span></li><li class="ii-people__row"><span class="ii-people__name"><?php echo esc_html( iroha_identity_t( 'person_5' ) ); ?></span><span class="ii-people__role"><?php echo esc_html( iroha_identity_t( 'person_5_role' ) ); ?></span></li><li class="ii-people__row"><span class="ii-people__name"><?php echo esc_html( iroha_identity_t( 'person_6' ) ); ?></span><span class="ii-people__role"><?php echo esc_html( iroha_identity_t( 'person_6_role' ) ); ?></span></li><li class="ii-people__row"><span class="ii-people__name"><?php echo esc_html( iroha_identity_t( 'person_7' ) ); ?></span><span class="ii-people__role"><?php echo esc_html( iroha_identity_t( 'person_7_role' ) ); ?></span></li></ul>
<!-- /wp:html -->

<!-- wp:group {"className":"ii-studio__portrait","layout":{"type":"default"}} -->
<div class="wp-block-group ii-studio__portrait"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ii-studio__face"} -->
<figure class="wp-block-image size-full ii-studio__face"><img src="<?php echo iroha_identity_img( 'img-10.webp' ); ?>" alt="<?php echo iroha_identity_a( 'alt_img10' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"ii-studio__cap"} -->
<p class="ii-studio__cap"><?php echo esc_html( iroha_identity_t( 'studio_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/people/' ); ?>"><?php echo esc_html( iroha_identity_t( 'studio_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
