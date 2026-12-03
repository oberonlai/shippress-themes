<?php
/**
 * Title: Home: vermilion question beside three photographs, ninety-day timeline foot
 * Slug: tsutaeru-bureau/front-hero
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Product-grid hero: a vermilion panel with the three-line tracked question, a rule, tagline and white button beside three equal photo columns that drift at different speeds, and an ink ninety-day timeline foot.
 */
?>
<!-- wp:group {"className":"tb-hero","tagName":"section","align":"full","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull tb-hero">
<!-- wp:group {"className":"tb-hero__main","layout":{"type":"default"}} -->
<div class="wp-block-group tb-hero__main">
<!-- wp:group {"className":"tb-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-hero__panel">
<!-- wp:heading {"level":1,"className":"tb-h1"} -->
<h1 class="wp-block-heading tb-h1"><?php echo esc_html( tsutaeru_bureau_t( 'hero_l1' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'hero_l2' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'hero_l3' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-tagline"} -->
<p class="tb-tagline"><?php echo esc_html( tsutaeru_bureau_t( 'hero_tag' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--white tb-btn--lg"} -->
<div class="wp-block-button tb-btn tb-btn--white tb-btn--lg"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tb-hero__grid">
<!-- wp:group {"className":"tb-hero__col sp-parallax tb-par-6","layout":{"type":"default"}} -->
<div class="wp-block-group tb-hero__col sp-parallax tb-par-6">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tsutaeru_bureau_img( 'h01-board.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-hero__col sp-parallax tb-par-10","layout":{"type":"default"}} -->
<div class="wp-block-group tb-hero__col sp-parallax tb-par-10">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tsutaeru_bureau_img( 'h02-proofs.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-hero__col sp-parallax tb-par-8","layout":{"type":"default"}} -->
<div class="wp-block-group tb-hero__col sp-parallax tb-par-8">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tsutaeru_bureau_img( 'h03-valve.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h03' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-hero__foot","layout":{"type":"default"}} -->
<div class="wp-block-group tb-hero__foot">
<!-- wp:html -->
<div class="tb-in"><div class="tb-tl__head"><p class="tb-tl__cap"><?php echo esc_html( tsutaeru_bureau_t( 'tl_cap' ) ); ?></p><a class="tb-tl__link" href="#ninety"><?php echo esc_html( tsutaeru_bureau_t( 'tl_link' ) ); ?></a></div><ol class="tb-tl"><li class="tb-tl__i"><span class="tb-tl__sq" aria-hidden="true"></span><span class="tb-tl__d"><span class="tb-tl__dl"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?></span>0</span><span class="tb-tl__l"><span class="tb-tl__lf"><?php echo esc_html( tsutaeru_bureau_t( 'tl_d0' ) ); ?></span><span class="tb-tl__ls"><?php echo esc_html( tsutaeru_bureau_t( 'tl_s0' ) ); ?></span></span></li><li class="tb-tl__i"><span class="tb-tl__sq" aria-hidden="true"></span><span class="tb-tl__d"><span class="tb-tl__dl"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?></span>14</span><span class="tb-tl__l"><span class="tb-tl__lf"><?php echo esc_html( tsutaeru_bureau_t( 'tl_d14' ) ); ?></span><span class="tb-tl__ls"><?php echo esc_html( tsutaeru_bureau_t( 'tl_s14' ) ); ?></span></span></li><li class="tb-tl__i"><span class="tb-tl__sq" aria-hidden="true"></span><span class="tb-tl__d"><span class="tb-tl__dl"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?></span>30</span><span class="tb-tl__l"><span class="tb-tl__lf"><?php echo esc_html( tsutaeru_bureau_t( 'tl_d30' ) ); ?></span><span class="tb-tl__ls"><?php echo esc_html( tsutaeru_bureau_t( 'tl_s30' ) ); ?></span></span></li><li class="tb-tl__i"><span class="tb-tl__sq" aria-hidden="true"></span><span class="tb-tl__d"><span class="tb-tl__dl"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?></span>60</span><span class="tb-tl__l"><span class="tb-tl__lf"><?php echo esc_html( tsutaeru_bureau_t( 'tl_d60' ) ); ?></span><span class="tb-tl__ls"><?php echo esc_html( tsutaeru_bureau_t( 'tl_s60' ) ); ?></span></span></li><li class="tb-tl__i"><span class="tb-tl__sq" aria-hidden="true"></span><span class="tb-tl__d"><span class="tb-tl__dl"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?></span>90</span><span class="tb-tl__l"><span class="tb-tl__lf"><?php echo esc_html( tsutaeru_bureau_t( 'tl_d90' ) ); ?></span><span class="tb-tl__ls"><?php echo esc_html( tsutaeru_bureau_t( 'tl_s90' ) ); ?></span></span></li></ol></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
