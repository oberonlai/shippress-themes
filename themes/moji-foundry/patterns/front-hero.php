<?php
/**
 * Title: Front: lamp-lit hero with stats row
 * Slug: moji-foundry/front-hero
 * Categories: moji-foundry
 * Keywords: hero
 * Viewport Width: 1440
 * Inserter: no
 * Description: Full-bleed low-key photograph that drifts slowly (sp-parallax), the headline overlaid on the left, a New pill, a lede, two pills and a hairline stats row of four numbers at the foot.
 */
?>
<!-- wp:cover {"url":"<?php echo moji_foundry_img( 'p01.webp' ); ?>","alt":"<?php echo moji_foundry_a( 'alt_p01' ); ?>","dimRatio":100,"customGradient":"linear-gradient(90deg,rgba(27,30,33,.62) 0%,rgba(27,30,33,.38) 48%,rgba(27,30,33,.12) 100%)","focalPoint":{"x":0.62,"y":0.55},"align":"full","className":"mj-hero sp-parallax"} -->
<div class="wp-block-cover alignfull mj-hero sp-parallax"><img class="wp-block-cover__image-background" alt="<?php echo moji_foundry_a( 'alt_p01' ); ?>" src="<?php echo moji_foundry_img( 'p01.webp' ); ?>" style="object-position:62% 55%" data-object-fit="cover" data-object-position="62% 55%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(90deg,rgba(27,30,33,.62) 0%,rgba(27,30,33,.38) 48%,rgba(27,30,33,.12) 100%)"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"mj-hero__new"} -->
<p class="mj-hero__new"><a class="mj-pill mj-pill--accent" href="<?php echo moji_foundry_url( '/moji-sans/' ); ?>"><?php echo esc_html( moji_foundry_t( 'hero_new' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"mj-h1 mj-hero__h1"} -->
<h1 class="wp-block-heading mj-h1 mj-hero__h1"><?php echo esc_html( moji_foundry_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-hero__lede"} -->
<p class="mj-hero__lede"><?php echo esc_html( moji_foundry_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"mj-hero__btns"} -->
<div class="wp-block-buttons mj-hero__btns"><!-- wp:button {"className":"mj-btn mj-btn--fill"} -->
<div class="wp-block-button mj-btn mj-btn--fill"><a class="wp-block-button__link wp-element-button" href="<?php echo moji_foundry_url( '/typefaces/' ); ?>"><?php echo esc_html( moji_foundry_t( 'hero_cta1' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"mj-btn mj-btn--line is-style-outline"} -->
<div class="wp-block-button mj-btn mj-btn--line is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo moji_foundry_url( '/custom-type/' ); ?>"><?php echo esc_html( moji_foundry_t( 'hero_cta2' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:html -->
<div class="mj-stats"><div class="mj-stat"><p class="mj-stat__n sp-count">14</p><p class="mj-stat__l"><?php echo esc_html( moji_foundry_t( 'stat_1' ) ); ?></p></div><div class="mj-stat"><p class="mj-stat__n sp-count">612</p><p class="mj-stat__l"><?php echo esc_html( moji_foundry_t( 'stat_2' ) ); ?></p></div><div class="mj-stat"><p class="mj-stat__n">4</p><p class="mj-stat__l"><?php echo esc_html( moji_foundry_t( 'stat_3' ) ); ?></p></div><div class="mj-stat"><p class="mj-stat__n">2014</p><p class="mj-stat__l"><?php echo esc_html( moji_foundry_t( 'stat_4' ) ); ?></p></div></div>
<!-- /wp:html --></div></div>
<!-- /wp:cover -->
