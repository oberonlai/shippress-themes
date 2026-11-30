<?php
/**
 * Title: Home: split hero on a solid panel
 * Slug: tejun-check/front-hero
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: Solid rust-grey panel on the left with the headline and the arrow-tab button, a high-key photograph standing on a giant arc on the right, two drifting discs and a four-figure stats row.
 */
?>
<!-- wp:group {"className":"tj-hero","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-hero"><!-- wp:group {"className":"tj-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tj-hero__panel"><!-- wp:paragraph {"className":"tj-eyebrow"} -->
<p class="tj-eyebrow"><?php echo esc_html( tejun_check_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-h1"} -->
<h1 class="wp-block-heading tj-h1"><?php echo esc_html( tejun_check_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead"} -->
<p class="tj-lead"><?php echo esc_html( tejun_check_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tj-btn" href="#early-access"><span class="tj-btn__flag"><?php echo esc_html( tejun_check_t( 'cta_flag' ) ); ?></span><span class="tj-btn__label"><?php echo esc_html( tejun_check_t( 'cta' ) ); ?></span><span class="tj-btn__tab" aria-hidden="true"><svg viewBox="0 0 12 12" width="8" height="8" aria-hidden="true" focusable="false"><path d="M4 1.5 8.5 6 4 10.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="tj-qcwrap sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><span class="tj-qc"></span></div></div>
<!-- /wp:html --><!-- wp:html -->
<div class="tj-arcwrap tj-hero__arcwrap sp-parallax" aria-hidden="true"><div class="sp-parallax__layer"><div class="tj-arc tj-arc--sabi"></div></div></div>
<!-- /wp:html --><!-- wp:html -->
<div class="tj-discwrap tj-discwrap--a sp-parallax" aria-hidden="true" style="--sp-par:12%"><div class="sp-parallax__layer"><span class="tj-disc tj-disc--tint"></span></div></div>
<!-- /wp:html --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-hero__photo"} -->
<figure class="wp-block-image size-full tj-hero__photo"><img src="<?php echo tejun_check_img( 'p01-hero-supervisor.webp' ); ?>" alt="<?php echo esc_attr( tejun_check_t( 'alt_p01' ) ); ?>"/></figure>
<!-- /wp:image --><!-- wp:html -->
<div class="tj-discwrap tj-discwrap--b sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><span class="tj-disc tj-disc--rust"></span></div></div>
<!-- /wp:html --><!-- wp:group {"className":"tj-stats","layout":{"type":"default"}} -->
<div class="wp-block-group tj-stats"><!-- wp:group {"className":"tj-stat","layout":{"type":"default"}} -->
<div class="wp-block-group tj-stat"><!-- wp:paragraph {"className":"tj-stat__n"} -->
<p class="tj-stat__n"><?php echo esc_html( tejun_check_t( 'stat1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-stat__l"} -->
<p class="tj-stat__l"><?php echo esc_html( tejun_check_t( 'stat1_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-stat","layout":{"type":"default"}} -->
<div class="wp-block-group tj-stat"><!-- wp:paragraph {"className":"tj-stat__n"} -->
<p class="tj-stat__n"><?php echo esc_html( tejun_check_t( 'stat2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-stat__l"} -->
<p class="tj-stat__l"><?php echo esc_html( tejun_check_t( 'stat2_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-stat","layout":{"type":"default"}} -->
<div class="wp-block-group tj-stat"><!-- wp:paragraph {"className":"tj-stat__n"} -->
<p class="tj-stat__n"><?php echo esc_html( tejun_check_t( 'stat3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-stat__l"} -->
<p class="tj-stat__l"><?php echo esc_html( tejun_check_t( 'stat3_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-stat","layout":{"type":"default"}} -->
<div class="wp-block-group tj-stat"><!-- wp:paragraph {"className":"tj-stat__n"} -->
<p class="tj-stat__n"><?php echo esc_html( tejun_check_t( 'stat4_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-stat__l"} -->
<p class="tj-stat__l"><?php echo esc_html( tejun_check_t( 'stat4_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
