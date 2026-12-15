<?php
/**
 * Title: Home: framed window hero
 * Slug: naibu-forum/front-hero
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Framed documentary window (r16, inset 40px, slow parallax and settle), pill and two-line headline below it, lead and two pills, stats row at the foot.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-hero","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-hero"><!-- wp:group {"className":"nf-hero__win","layout":{"type":"default"}} -->
<div class="wp-block-group nf-hero__win"><!-- wp:group {"className":"nf-win sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group nf-win sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nf-win__fig"} -->
<figure class="wp-block-image size-full nf-win__fig"><img src="<?php echo naibu_forum_img( 'hero-briefing.webp' ); ?>" alt="<?php echo naibu_forum_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-in nf-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in nf-hero__text"><!-- wp:group {"className":"nf-hero__l","layout":{"type":"default"}} -->
<div class="wp-block-group nf-hero__l"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'hero_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display-xl","className":"nf-h1"} -->
<h1 class="wp-block-heading nf-h1 has-display-xl-font-size"><?php echo naibu_forum_lines( 'hero_h1' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-hero__r","layout":{"type":"default"}} -->
<div class="wp-block-group nf-hero__r"><!-- wp:paragraph {"className":"nf-lead"} -->
<p class="nf-lead"><?php echo esc_html( naibu_forum_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"nf-btns"} -->
<div class="wp-block-buttons nf-btns"><!-- wp:button {"className":"nf-btn"} -->
<div class="wp-block-button nf-btn"><a class="wp-block-button__link wp-element-button" href="/apply/"><?php echo esc_html( naibu_forum_t( 'cta_apply' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"nf-btn nf-btn--line"} -->
<div class="wp-block-button nf-btn nf-btn--line"><a class="wp-block-button__link wp-element-button" href="/notices/"><?php echo esc_html( naibu_forum_t( 'cta_notices' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-stats","layout":{"type":"default"}} -->
<div class="wp-block-group nf-stats"><!-- wp:group {"className":"nf-stat","layout":{"type":"default"}} -->
<div class="wp-block-group nf-stat"><!-- wp:paragraph {"className":"nf-stat__n sp-count"} -->
<p class="nf-stat__n sp-count"><?php echo esc_html( naibu_forum_t( 'stat_1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-stat__l"} -->
<p class="nf-stat__l"><?php echo esc_html( naibu_forum_t( 'stat_1_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-stat","layout":{"type":"default"}} -->
<div class="wp-block-group nf-stat"><!-- wp:paragraph {"className":"nf-stat__n sp-count"} -->
<p class="nf-stat__n sp-count"><?php echo esc_html( naibu_forum_t( 'stat_2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-stat__l"} -->
<p class="nf-stat__l"><?php echo esc_html( naibu_forum_t( 'stat_2_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-stat","layout":{"type":"default"}} -->
<div class="wp-block-group nf-stat"><!-- wp:paragraph {"className":"nf-stat__n sp-count"} -->
<p class="nf-stat__n sp-count"><?php echo esc_html( naibu_forum_t( 'stat_3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-stat__l"} -->
<p class="nf-stat__l"><?php echo esc_html( naibu_forum_t( 'stat_3_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
