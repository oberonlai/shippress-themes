<?php
/**
 * Title: Home: inset card hero
 * Slug: sousa-studio/front-hero
 * Categories: sousa-studio
 * Keywords: front
 * Viewport Width: 1440
 * Inserter: no
 * Description: Night hero: rounded inset card with a glowing dashboard photograph, headline below, and a ruled stats row.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ss-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-hero"><!-- wp:group {"className":"ss-hero__card sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ss-hero__card sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ss-hero__img"} -->
<figure class="wp-block-image size-full ss-hero__img"><img src="<?php echo sousa_studio_img( 'p01.webp' ); ?>" alt="<?php echo sousa_studio_a( 'x0b407113' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ss-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group ss-hero__text"><!-- wp:heading {"level":1,"className":"ss-h1"} -->
<h1 class="wp-block-heading ss-h1"><span><?php echo esc_html( sousa_studio_t( 'x6b289c30' ) ); ?></span> <span class="ss-h1__2"><?php echo esc_html( sousa_studio_t( 'x04825004' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:group {"className":"ss-hero__side","layout":{"type":"default"}} -->
<div class="wp-block-group ss-hero__side"><!-- wp:paragraph {"className":"ss-tagline"} -->
<p class="ss-tagline"><?php echo esc_html( sousa_studio_t( 'xac442803' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ss-link"} -->
<p class="ss-link"><a href="#work"><?php echo esc_html( sousa_studio_t( 'x6c718528' ) ); ?> &darr;</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ss-stats"><div class="ss-stat"><p class="ss-stat__num sp-count">38</p><p class="ss-stat__lab"><?php echo esc_html( sousa_studio_t( 'xa36822a4' ) ); ?></p></div><div class="ss-stat"><p class="ss-stat__num sp-count">26</p><p class="ss-stat__lab"><?php echo esc_html( sousa_studio_t( 'xd3656637' ) ); ?></p></div><div class="ss-stat"><p class="ss-stat__num sp-count">9</p><p class="ss-stat__lab"><?php echo esc_html( sousa_studio_t( 'x906a8931' ) ); ?></p></div><div class="ss-stat"><p class="ss-stat__num sp-count">12<span> <?php echo esc_html( sousa_studio_t( 'x5d2bf8e6' ) ); ?></span></p><p class="ss-stat__lab"><?php echo esc_html( sousa_studio_t( 'x90704863' ) ); ?></p><p class="ss-stat__status"><i class="ss-dotc" aria-hidden="true"></i><?php echo esc_html( sousa_studio_t( 'x9770283c' ) ); ?></p></div></div>
<!-- /wp:html --></section>
<!-- /wp:group -->
