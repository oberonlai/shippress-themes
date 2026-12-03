<?php
/**
 * Title: Home: a founder's story
 * Slug: hamon-studio/front-story
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Description: A framed portrait beside a quote and one short story.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-storysec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-storysec"><!-- wp:group {"className":"hm-wrap hm-split2 hm-split2--7-5","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-split2 hm-split2--7-5"><!-- wp:group {"className":"hm-frame hm-frame--story sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hm-frame hm-frame--story sp-reveal sp-reveal--up"><!-- wp:group {"className":"hm-frame__rebate","layout":{"type":"default"}} -->
<div class="wp-block-group hm-frame__rebate"><!-- wp:paragraph {"className":"hm-frame__no"} -->
<p class="hm-frame__no">07</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-frame__sub"} -->
<p class="hm-frame__sub">▸ 07A</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hm-frame__img hm-grain"} -->
<figure class="wp-block-image size-full hm-frame__img hm-grain"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/p14-marisol.webp' ) ); ?>" alt="<?php echo esc_attr( hamon_studio_t( 'alt_p14' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-story__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hm-story__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"hm-sublabel"} -->
<p class="hm-sublabel"><?php echo esc_html( hamon_studio_t( 'story_sub' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"hm-quote"} -->
<h2 class="wp-block-heading hm-quote"><?php echo esc_html( hamon_studio_t( 'story_quote' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-quote__name"} -->
<p class="hm-quote__name"><?php echo esc_html( hamon_studio_t( 'story_name' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-body"} -->
<p class="hm-body"><?php echo esc_html( hamon_studio_t( 'story_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"hm-textlink"} -->
<p class="hm-textlink"><a href="/stories/"><?php echo esc_html( hamon_studio_t( 'story_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
