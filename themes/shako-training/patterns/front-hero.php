<?php
/**
 * Title: Home: split yard hero
 * Slug: shako-training/front-hero
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Description: Illustrated yard window on the left (three scenes cross-fade, the next one peeks at the edge), a solid pine panel with the two-colour headline on the right, and a foot band with a week timeline and operator names.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"top","className":"sh-herowrap","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull sh-herowrap"><!-- wp:group {"className":"sh-hero","layout":{"type":"default"}} -->
<div class="wp-block-group sh-hero"><!-- wp:group {"className":"sh-hero__win","layout":{"type":"default"}} -->
<div class="wp-block-group sh-hero__win"><!-- wp:html -->
<figure class="sh-scenes"><img class="sh-scene sh-scene--1" src="<?php echo shako_training_img( 'hero-yard-mast.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p01' ) ); ?>" decoding="async"/><img class="sh-scene sh-scene--2" src="<?php echo shako_training_img( 'hero-yard-reach.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p02' ) ); ?>" decoding="async"/><img class="sh-scene sh-scene--3" src="<?php echo shako_training_img( 'hero-yard-checks.webp' ); ?>" alt="<?php echo esc_attr( shako_training_t( 'alt_p03' ) ); ?>" decoding="async"/></figure><figure class="sh-peek" aria-hidden="true"><img src="<?php echo shako_training_img( 'hero-yard-reach.webp' ); ?>" alt="" decoding="async"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sh-hero__panel"><!-- wp:html -->
<svg class="sh-emblem" viewBox="0 0 64 64" width="64" height="64" aria-hidden="true" focusable="false"><rect width="64" height="64" fill="#556656"/><rect x="3.5" y="3.5" width="57" height="57" fill="none" stroke="#fff" stroke-width="1"/><path d="M29.5 12h5v40h-5z M19 22h26v5H19z" fill="#fff"/></svg>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"sh-tagline"} -->
<p class="sh-tagline"><?php echo esc_html( shako_training_t( 'hero_tag' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"sh-h1"} -->
<h1 class="wp-block-heading sh-h1"><?php echo esc_html( shako_training_t( 'hero_h1a' ) ); ?><br><span class="sh-h1__b"><?php echo esc_html( shako_training_t( 'hero_h1b' ) ); ?></span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sh-lead"} -->
<p class="sh-lead"><?php echo esc_html( shako_training_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"sh-hero__btns"} -->
<div class="wp-block-buttons sh-hero__btns">
<!-- wp:button {"className":"sh-btn--straw"} -->
<div class="wp-block-button sh-btn--straw"><a class="wp-block-button__link wp-element-button" href="<?php echo shako_training_url( '/training-days/' ); ?>"><?php echo esc_html( shako_training_t( 'hero_cta' ) ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline sh-btn--line"} -->
<div class="wp-block-button is-style-outline sh-btn--line"><a class="wp-block-button__link wp-element-button" href="<?php echo shako_training_url( '/book/' ); ?>"><?php echo esc_html( shako_training_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-herofoot","layout":{"type":"default"}} -->
<div class="wp-block-group sh-herofoot"><!-- wp:group {"className":"sh-herofoot__l","layout":{"type":"default"}} -->
<div class="wp-block-group sh-herofoot__l"><!-- wp:html -->
<input class="sh-pause__in" type="checkbox" id="sh-pause"><div class="sh-tl"><ol class="sh-tl__ticks"><li class="sh-tick sh-tick--1"><i></i><span><?php echo esc_html( shako_training_t( 'day_1' ) ); ?></span></li><li class="sh-tick sh-tick--2"><i></i><span><?php echo esc_html( shako_training_t( 'day_2' ) ); ?></span></li><li class="sh-tick sh-tick--3"><i></i><span><?php echo esc_html( shako_training_t( 'day_3' ) ); ?></span></li><li class="sh-tick sh-tick--4"><i></i><span><?php echo esc_html( shako_training_t( 'day_4' ) ); ?></span></li><li class="sh-tick sh-tick--5"><i></i><span><?php echo esc_html( shako_training_t( 'day_5' ) ); ?></span></li><li class="sh-tick sh-tick--end"><i></i><span><?php echo esc_html( shako_training_t( 'tl_start' ) ); ?></span></li></ol><label class="sh-pause__lb" for="sh-pause"><?php echo esc_html( shako_training_t( 'tl_pause' ) ); ?></label></div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"sh-herofoot__r","layout":{"type":"default"}} -->
<div class="wp-block-group sh-herofoot__r"><!-- wp:group {"className":"sh-logos","layout":{"type":"default"}} -->
<div class="wp-block-group sh-logos"><!-- wp:paragraph {"className":"sh-logos__label"} -->
<p class="sh-logos__label"><?php echo esc_html( shako_training_t( 'logos_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"sh-logos__list"} -->
<ul class="wp-block-list sh-logos__list"><!-- wp:list-item -->
<li><?php echo esc_html( shako_training_t( 'logo_1' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html( shako_training_t( 'logo_2' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html( shako_training_t( 'logo_3' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html( shako_training_t( 'logo_4' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html( shako_training_t( 'logo_5' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
