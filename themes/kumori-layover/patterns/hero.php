<?php
/**
 * Title: Hero: diagonal split, seam headline, notice card, booking bar
 * Slug: kumori-layover/hero
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: First screen: slate panel and a night-desk photograph cut on a diagonal seam, the headline across the seam, a docked notice card on the photo and a booking bar of facts at the foot.
 */
?>
<!-- wp:group {"tagName":"section","className":"kl-hero","layout":{"type":"default"}} -->
<section class="wp-block-group kl-hero"><!-- wp:group {"className":"kl-hero__photo","layout":{"type":"default"}} -->
<div class="wp-block-group kl-hero__photo"><!-- wp:group {"className":"kl-hero__par sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kl-hero__par sp-parallax"><!-- wp:group {"className":"sp-parallax__layer","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax__layer"><!-- wp:group {"className":"kl-fade","layout":{"type":"default"}} -->
<div class="wp-block-group kl-fade"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kl-fade__f kl-fade__f--alt"} -->
<figure class="wp-block-image size-full kl-fade__f kl-fade__f--alt"><img src="<?php echo kumori_layover_img( 'p02-lobby-arrival.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kl-fade__f kl-fade__f--alt"} -->
<figure class="wp-block-image size-full kl-fade__f kl-fade__f--alt"><img src="<?php echo kumori_layover_img( 'p03-ready-room.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kl-fade__f"} -->
<figure class="wp-block-image size-full kl-fade__f"><img src="<?php echo kumori_layover_img( 'p01-night-desk.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group kl-hero__text"><!-- wp:paragraph {"className":"kl-eyebrow"} -->
<p class="kl-eyebrow"><?php echo esc_html( kumori_layover_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"kl-h1"} -->
<h1 class="wp-block-heading kl-h1"><?php echo esc_html( kumori_layover_t( 'hero_h1a' ) ); ?><br class="kl-br"><?php echo esc_html( kumori_layover_t( 'hero_h1b' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-lede"} -->
<p class="kl-lede"><?php echo esc_html( kumori_layover_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-notice kl-notice--hero","layout":{"type":"default"}} -->
<div class="wp-block-group kl-notice kl-notice--hero"><!-- wp:html -->
<p class="kl-notice__eyebrow"><span class="kl-dot" aria-hidden="true"></span><?php echo esc_html( kumori_layover_t( 'notice_eyebrow' ) ); ?></p>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"className":"kl-notice__title"} -->
<h3 class="wp-block-heading kl-notice__title"><?php echo esc_html( kumori_layover_t( 'notice_title' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-notice__text"} -->
<p class="kl-notice__text"><?php echo esc_html( kumori_layover_t( 'notice_text' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<p class="kl-notice__foot"><span><?php echo esc_html( kumori_layover_t( 'notice_from' ) ); ?></span><a href="<?php echo esc_url( home_url( '/night-desk/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'notice_link' ) ); ?></a></p>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-bookbar","layout":{"type":"default"}} -->
<div class="wp-block-group kl-bookbar"><!-- wp:group {"className":"kl-bookbar__cells","layout":{"type":"default"}} -->
<div class="wp-block-group kl-bookbar__cells"><!-- wp:group {"className":"kl-bookbar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kl-bookbar__c"><!-- wp:paragraph {"className":"kl-bookbar__l"} -->
<p class="kl-bookbar__l"><?php echo esc_html( kumori_layover_t( 'bar1_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-bookbar__v"} -->
<p class="kl-bookbar__v"><?php echo esc_html( kumori_layover_t( 'bar1_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-bookbar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kl-bookbar__c"><!-- wp:paragraph {"className":"kl-bookbar__l"} -->
<p class="kl-bookbar__l"><?php echo esc_html( kumori_layover_t( 'bar2_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-bookbar__v"} -->
<p class="kl-bookbar__v"><?php echo esc_html( kumori_layover_t( 'bar2_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-bookbar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kl-bookbar__c"><!-- wp:paragraph {"className":"kl-bookbar__l"} -->
<p class="kl-bookbar__l"><?php echo esc_html( kumori_layover_t( 'bar3_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-bookbar__v"} -->
<p class="kl-bookbar__v"><?php echo esc_html( kumori_layover_t( 'bar3_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-bookbar__c","layout":{"type":"default"}} -->
<div class="wp-block-group kl-bookbar__c"><!-- wp:paragraph {"className":"kl-bookbar__l"} -->
<p class="kl-bookbar__l"><?php echo esc_html( kumori_layover_t( 'bar4_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-bookbar__v"} -->
<p class="kl-bookbar__v"><?php echo esc_html( kumori_layover_t( 'bar4_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"kl-bookbar__go"} -->
<p class="kl-bookbar__go"><a href="<?php echo esc_url( home_url( '/book-a-block/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'bar_go' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
