<?php
/**
 * Title: Hero: case-file triptych
 * Slug: shikai-clinic/front-hero
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Description: Three equal columns: headline and tick list, a framed window with a vertical tag, and a tilted print cut by the viewport edge, with a stats row below.
 */
?>
<!-- wp:group {"className":"sk-hero","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-hero"><!-- wp:group {"className":"sk-hero__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__in"><!-- wp:group {"className":"sk-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__grid"><!-- wp:group {"className":"sk-hero__left","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__left"><!-- wp:paragraph {"className":"sk-eyebrow"} -->
<p class="sk-eyebrow"><?php echo esc_html( shikai_clinic_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sk-h1","anchor":"top"} -->
<h1 class="wp-block-heading sk-h1" id="top"><?php foreach ( explode( '|', shikai_clinic_t( 'hero_h1' ) ) as $sk_line ) : ?><span class="sk-line"><span><?php echo esc_html( $sk_line ); ?></span></span> <?php endforeach; ?></h1>
<!-- /wp:heading --><!-- wp:group {"className":"sk-ticks","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ticks"><!-- wp:paragraph {"className":"sk-ticks__t"} -->
<p class="sk-ticks__t"><?php echo esc_html( shikai_clinic_t( 'ticks_title' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"sk-ticks__list"} -->
<ul class="wp-block-list sk-ticks__list"><!-- wp:list-item -->
<li><?php echo esc_html( shikai_clinic_t( 'tick1' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( shikai_clinic_t( 'tick2' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( shikai_clinic_t( 'tick3' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( shikai_clinic_t( 'tick4' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( shikai_clinic_t( 'tick5' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sk-hero__line"} -->
<p class="sk-hero__line"><?php echo esc_html( shikai_clinic_t( 'hero_line' ) ); ?> <a href="<?php echo shikai_clinic_url( '/first-visit/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'hero_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-hero__mid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__mid"><!-- wp:paragraph {"className":"sk-tag"} -->
<p class="sk-tag"><?php echo esc_html( shikai_clinic_t( 'hero_tag' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sk-window","layout":{"type":"default"}} -->
<div class="wp-block-group sk-window"><!-- wp:group {"className":"sk-window__ph","layout":{"type":"default"}} -->
<div class="wp-block-group sk-window__ph"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-win sk-win--1"} -->
<figure class="wp-block-image size-large sk-win sk-win--1"><img src="<?php echo shikai_clinic_img( 'p01-slit-lamp.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-win sk-win--2"} -->
<figure class="wp-block-image size-large sk-win sk-win--2"><img src="<?php echo shikai_clinic_img( 'p02-quiet-room.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-win sk-win--3"} -->
<figure class="wp-block-image size-large sk-win sk-win--3"><img src="<?php echo shikai_clinic_img( 'p03-oct.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sk-hero__cap"} -->
<p class="sk-hero__cap"><?php echo esc_html( shikai_clinic_t( 'hero_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-hero__right","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__right"><!-- wp:group {"className":"sk-notice","layout":{"type":"default"}} -->
<div class="wp-block-group sk-notice"><!-- wp:paragraph {"className":"sk-notice__l"} -->
<p class="sk-notice__l"><?php echo esc_html( shikai_clinic_t( 'notice_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-notice__t"} -->
<p class="sk-notice__t"><?php echo esc_html( shikai_clinic_t( 'notice_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-print","layout":{"type":"default"}} -->
<div class="wp-block-group sk-print"><!-- wp:group {"className":"sk-print__ph sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-print__ph sp-parallax"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-print__img"} -->
<figure class="wp-block-image size-large sk-print__img"><img src="<?php echo shikai_clinic_img( 'p04-chart-room.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-hero__notes","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__notes"><!-- wp:paragraph {"className":""} -->
<p class=""><?php echo esc_html( shikai_clinic_t( 'note1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":""} -->
<p class=""><?php echo esc_html( shikai_clinic_t( 'note2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":""} -->
<p class=""><?php echo esc_html( shikai_clinic_t( 'note3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-stats","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stats"><!-- wp:group {"className":"sk-stat","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stat"><!-- wp:paragraph {"className":"sk-stat__n sp-count"} -->
<p class="sk-stat__n sp-count">180<span class="sk-stat__u"><?php echo esc_html( shikai_clinic_t( 'stat_a_u' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-stat__l"} -->
<p class="sk-stat__l"><?php echo esc_html( shikai_clinic_t( 'stat_a_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-stat","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stat"><!-- wp:paragraph {"className":"sk-stat__n sp-count"} -->
<p class="sk-stat__n sp-count">1<span class="sk-stat__u"><?php echo esc_html( shikai_clinic_t( 'stat_b_u' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-stat__l"} -->
<p class="sk-stat__l"><?php echo esc_html( shikai_clinic_t( 'stat_b_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-stat","layout":{"type":"default"}} -->
<div class="wp-block-group sk-stat"><!-- wp:paragraph {"className":"sk-stat__n sp-count"} -->
<p class="sk-stat__n sp-count">17:00</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-stat__l"} -->
<p class="sk-stat__l"><?php echo esc_html( shikai_clinic_t( 'stat_c_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
