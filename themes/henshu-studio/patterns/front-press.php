<?php
/**
 * Title: Home: press band
 * Slug: henshu-studio/front-press
 * Categories: henshu-studio
 * Viewport Width: 1440
 * Description: Full-bleed parallax photograph of a press check with a stage caption and a ghost word.
 */
?>
<!-- wp:group {"align":"full","className":"hs-press sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull hs-press sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hs-press__img"} -->
<figure class="wp-block-image size-full hs-press__img"><img src="<?php echo henshu_studio_img( 'img-09.webp' ); ?>" alt="<?php echo esc_attr( henshu_studio_t( 'ab4dacb17' ) ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:html -->
<p class="hs-ghost hs-ghost--stage hs-ghost--press" aria-hidden="true"><?php echo wp_kses_post( henshu_studio_t( 'kce6566a7' ) ); ?></p>
<!-- /wp:html -->
<!-- wp:group {"className":"hs-press__cap","layout":{"type":"default"}} -->
<div class="wp-block-group hs-press__cap"><!-- wp:heading {"level":2,"className":"hs-caption"} -->
<h2 class="wp-block-heading hs-caption"><?php echo wp_kses_post( henshu_studio_t( 'k2d7058eb' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hs-press__sub"} -->
<p class="hs-press__sub"><?php echo wp_kses_post( henshu_studio_t( 'kf529a25a' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
