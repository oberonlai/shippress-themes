<?php
/**
 * Title: Home: collage hero
 * Slug: shokan-studio/front-hero
 * Categories: shokan-studio
 * Viewport Width: 1440
 * Description: Collage hero: circle photo with two prints and three tailed stamps on a solid sunflower panel, the giant 30 headline, one pill and a four-card finding row.
 */
?>
<!-- wp:group {"align":"full","className":"sk-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-hero">
<!-- wp:group {"className":"sk-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__panel">
<!-- wp:html -->
<div class="sk-stripe sk-stripe--tl" aria-hidden="true"></div>
<div class="sk-stripe sk-stripe--br" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__grid">
<!-- wp:group {"className":"sk-collage","layout":{"type":"default"}} -->
<div class="wp-block-group sk-collage">
<!-- wp:group {"className":"sk-circle sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-circle sp-parallax">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo shokan_studio_img( 'hero-map-marker.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_k1' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-print sk-print--a"} -->
<figure class="wp-block-image size-full sk-print sk-print--a"><img src="<?php echo shokan_studio_img( 'hero-inbox-proof.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_k2' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-print sk-print--b"} -->
<figure class="wp-block-image size-full sk-print sk-print--b"><img src="<?php echo shokan_studio_img( 'hero-desk.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_k3' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"sk-stamp sk-stamp--1"} -->
<p class="sk-stamp sk-stamp--1"><em><?php echo esc_html( shokan_studio_t( 'hero_st1_d' ) ); ?></em><strong><?php echo esc_html( shokan_studio_t( 'hero_st1_a' ) ); ?> <mark><?php echo esc_html( shokan_studio_t( 'hero_st1_m' ) ); ?></mark></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-stamp sk-stamp--2"} -->
<p class="sk-stamp sk-stamp--2"><em><?php echo esc_html( shokan_studio_t( 'hero_st2_d' ) ); ?></em><strong><mark><?php echo esc_html( shokan_studio_t( 'hero_st2_m' ) ); ?></mark></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-stamp sk-stamp--3"} -->
<p class="sk-stamp sk-stamp--3"><em><?php echo esc_html( shokan_studio_t( 'hero_st3_d' ) ); ?></em><strong><?php echo esc_html( shokan_studio_t( 'hero_st3_a' ) ); ?> <mark><?php echo esc_html( shokan_studio_t( 'hero_st3_m' ) ); ?></mark></strong></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__text">
<!-- wp:paragraph {"className":"sk-hero__label"} -->
<p class="sk-hero__label"><?php echo esc_html( shokan_studio_t( 'hero_label' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"sk-h1"} -->
<h1 class="wp-block-heading sk-h1"><?php echo esc_html( shokan_studio_t( 'hero_h1a' ) ); ?><br><span class="sk-giant"><?php echo esc_html( shokan_studio_t( 'hero_h1n' ) ); ?></span> <?php echo esc_html( shokan_studio_t( 'hero_h1b' ) ); ?><br><?php echo esc_html( shokan_studio_t( 'hero_h1c' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:buttons {"className":"sk-pill sk-pill--sun"} -->
<div class="wp-block-buttons sk-pill sk-pill--sun"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/request/"><?php echo esc_html( shokan_studio_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"sk-hero__note"} -->
<p class="sk-hero__note"><?php echo esc_html( shokan_studio_t( 'hero_note' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-hero__cards","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__cards">
<!-- wp:paragraph {"className":"sk-hero__found"} -->
<p class="sk-hero__found"><?php echo esc_html( shokan_studio_t( 'hero_found' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-cards sk-cards--4","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cards sk-cards--4">
<!-- wp:group {"className":"sk-card","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-card__img"} -->
<figure class="wp-block-image size-full sk-card__img"><img src="<?php echo shokan_studio_img( 'finding-welcome.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_f1' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"sk-card__t"} -->
<p class="sk-card__t"><?php echo esc_html( shokan_studio_t( 'card1_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-card__meta","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card__meta">
<!-- wp:paragraph {"className":"sk-card__d"} -->
<p class="sk-card__d"><?php echo esc_html( shokan_studio_t( 'card1_d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-card__v"} -->
<p class="sk-card__v"><?php echo esc_html( shokan_studio_t( 'card1_v' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-card","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-card__img"} -->
<figure class="wp-block-image size-full sk-card__img"><img src="<?php echo shokan_studio_img( 'finding-stalled.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_f2' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"sk-card__t"} -->
<p class="sk-card__t"><?php echo esc_html( shokan_studio_t( 'card2_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-card__meta","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card__meta">
<!-- wp:paragraph {"className":"sk-card__d"} -->
<p class="sk-card__d"><?php echo esc_html( shokan_studio_t( 'card2_d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-card__v"} -->
<p class="sk-card__v"><?php echo esc_html( shokan_studio_t( 'card2_v' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-card","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-card__img"} -->
<figure class="wp-block-image size-full sk-card__img"><img src="<?php echo shokan_studio_img( 'finding-silence.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_f3' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"sk-card__t"} -->
<p class="sk-card__t"><?php echo esc_html( shokan_studio_t( 'card3_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-card__meta","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card__meta">
<!-- wp:paragraph {"className":"sk-card__d"} -->
<p class="sk-card__d"><?php echo esc_html( shokan_studio_t( 'card3_d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-card__v"} -->
<p class="sk-card__v"><?php echo esc_html( shokan_studio_t( 'card3_v' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-card","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-card__img"} -->
<figure class="wp-block-image size-full sk-card__img"><img src="<?php echo shokan_studio_img( 'finding-halfway.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_f4' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"sk-card__t"} -->
<p class="sk-card__t"><?php echo esc_html( shokan_studio_t( 'card4_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-card__meta","layout":{"type":"default"}} -->
<div class="wp-block-group sk-card__meta">
<!-- wp:paragraph {"className":"sk-card__d"} -->
<p class="sk-card__d"><?php echo esc_html( shokan_studio_t( 'card4_d' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-card__v"} -->
<p class="sk-card__v"><?php echo esc_html( shokan_studio_t( 'card4_v' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
