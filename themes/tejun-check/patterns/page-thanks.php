<?php
/**
 * Title: Page: Thanks
 * Slug: tejun-check/page-thanks
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: Thanks page: dark head with a briefing photograph and the arrow-tab button to the checks, then what happens after the email goes out.
 */
?>
<!-- wp:group {"className":"tj-pagehead tj-dark","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead tj-dark"><!-- wp:html -->
<div class="tj-arcwrap tj-pagehead__arcwrap sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><div class="tj-arc tj-arc--stone"></div></div></div>
<div class="tj-discwrap tj-pagehead__disc sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><span class="tj-disc tj-disc--rust"></span></div></div>
<!-- /wp:html --><!-- wp:group {"className":"tj-in tj-pagehead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-pagehead__grid"><!-- wp:group {"className":"tj-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group tj-pagehead__text"><!-- wp:paragraph {"className":"tj-eyebrow"} -->
<p class="tj-eyebrow"><?php echo esc_html( tejun_check_t( 'nav_thanks' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-h1"} -->
<h1 class="wp-block-heading tj-h1"><?php echo esc_html( tejun_check_t( 'th_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead"} -->
<p class="tj-lead"><?php echo esc_html( tejun_check_t( 'th_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tj-btn" href="<?php echo tejun_check_url( '/checks/' ); ?>"><span class="tj-btn__label"><?php echo esc_html( tejun_check_t( 'thanks_cta' ) ); ?></span><span class="tj-btn__tab" aria-hidden="true"><svg viewBox="0 0 12 12" width="8" height="8" aria-hidden="true" focusable="false"><path d="M4 1.5 8.5 6 4 10.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-pagehead__photo"} -->
<figure class="wp-block-image size-full tj-pagehead__photo"><img src="<?php echo tejun_check_img( 'p15-briefing.webp' ); ?>" alt="<?php echo esc_attr( tejun_check_t( 'alt_p15' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'th_h_a' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'th_a_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'th_a_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'th_h_b' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'th_b_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'th_b_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-more"} -->
<p class="tj-more"><a href="<?php echo tejun_check_url( '/updates/' ); ?>"><?php echo esc_html( tejun_check_t( 'nav_updates' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
