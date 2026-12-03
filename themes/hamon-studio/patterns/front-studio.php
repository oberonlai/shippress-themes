<?php
/**
 * Title: Home: the studio
 * Slug: hamon-studio/front-studio
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: One photograph, three paragraphs and a line with all seven names.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-studiosec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-studiosec"><!-- wp:group {"className":"hm-wrap hm-wrap--col hm-split2 hm-split2--5-7","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--col hm-split2 hm-split2--5-7"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-studio__img sp-reveal sp-reveal--up"} -->
<figure class="wp-block-image size-full hm-studio__img sp-reveal sp-reveal--up"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/p15-ilse.webp' ) ); ?>" alt="<?php echo esc_attr( hamon_studio_t( 'alt_p15' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"hm-studio__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hm-studio__text sp-reveal sp-reveal--up"><!-- wp:group {"className":"hm-lockup hm-lockup--left","layout":{"type":"default"}} -->
<div class="wp-block-group hm-lockup hm-lockup--left"><!-- wp:heading {"className":"hm-title"} -->
<h2 class="wp-block-heading hm-title"><?php echo esc_html( hamon_studio_t( 'studio_title' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-sublabel"} -->
<p class="hm-sublabel"><?php echo esc_html( hamon_studio_t( 'studio_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'studio_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'studio_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'studio_p3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-names"} -->
<p class="hm-names"><?php echo esc_html( hamon_studio_t( 'studio_names' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
