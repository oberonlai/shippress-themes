<?php
/**
 * Title: Home: split hero with photo left, deep green panel and stats row
 * Slug: shanai-academy/front-hero
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Photo left (slow parallax), headline beside it on deep green, stats row as footer, 96px corner badge and an 8px emerald band.
 */
?>
<!-- wp:group {"align":"full","className":"sa-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sa-hero" id="top"><!-- wp:group {"className":"sa-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-hero__grid"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sa-hero__photo sp-parallax"} -->
<figure class="wp-block-image size-full sa-hero__photo sp-parallax"><img src="<?php echo shanai_academy_img( 'hero-memo-wall.webp' ); ?>" alt="<?php echo shanai_academy_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sa-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sa-hero__panel"><!-- wp:group {"className":"sa-hero__top","layout":{"type":"default"}} -->
<div class="wp-block-group sa-hero__top"><!-- wp:paragraph {"className":"sa-eyebrow sa-eyebrow--mint"} -->
<p class="sa-eyebrow sa-eyebrow--mint"><?php echo esc_html( shanai_academy_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display","className":"sa-h1"} -->
<h1 class="wp-block-heading sa-h1 has-display-font-size"><?php echo shanai_academy_lines( 'hero_h1' ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-lead"} -->
<p class="sa-lead"><?php echo esc_html( shanai_academy_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-cta","layout":{"type":"default"}} -->
<div class="wp-block-group sa-cta"><!-- wp:buttons {"className":"sa-btns"} -->
<div class="wp-block-buttons sa-btns"><!-- wp:button {"className":"sa-pill"} -->
<div class="wp-block-button sa-pill"><a class="wp-block-button__link wp-element-button" href="/enrol/"><?php echo esc_html( shanai_academy_t( 'cta_enrol' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"sa-link sa-link--light"} -->
<p class="sa-link sa-link--light"><a href="#weeks"><?php echo esc_html( shanai_academy_t( 'hero_see' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-stats","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stats"><!-- wp:group {"className":"sa-stat","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stat"><!-- wp:paragraph {"className":"sa-stat__n sp-count"} -->
<p class="sa-stat__n sp-count">41</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-stat__l"} -->
<p class="sa-stat__l"><?php echo esc_html( shanai_academy_t( 'stat1_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-stat","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stat"><!-- wp:paragraph {"className":"sa-stat__n sp-count"} -->
<p class="sa-stat__n sp-count">6</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-stat__l"} -->
<p class="sa-stat__l"><?php echo esc_html( shanai_academy_t( 'stat2_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-stat","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stat"><!-- wp:paragraph {"className":"sa-stat__n sp-count"} -->
<p class="sa-stat__n sp-count">236</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-stat__l"} -->
<p class="sa-stat__l"><?php echo esc_html( shanai_academy_t( 'stat3_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-badge","layout":{"type":"default"}} -->
<div class="wp-block-group sa-badge"><!-- wp:paragraph {"className":"sa-badge__n"} -->
<p class="sa-badge__n"><?php echo esc_html( shanai_academy_t( 'badge_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-badge__t"} -->
<p class="sa-badge__t"><?php echo shanai_academy_lines( 'badge_t' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-band8","layout":{"type":"default"}} -->
<div class="wp-block-group sa-band8"></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
