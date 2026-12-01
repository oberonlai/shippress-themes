<?php
/**
 * Title: Home: inset-card hero with a three-moment survey slideshow
 * Slug: fuda-signworks/front-hero
 * Categories: fuda-signworks
 * Keywords: signage, hero, survey
 * Viewport Width: 1440
 * Description: Text beside an inset photo card (text left, photo right) whose three survey moments cross-fade under a caption strip with a growing 1px line, then a row of three cards.
 */
?>
<!-- wp:group {"className":"fs-hero","tagName":"section","align":"full","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull fs-hero"><!-- wp:group {"className":"fs-in fs-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-hero__grid"><!-- wp:group {"className":"fs-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group fs-hero__text"><!-- wp:paragraph {"className":"fs-eyebrow"} -->
<p class="fs-eyebrow"><?php echo esc_html( fuda_signworks_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<h1 class="wp-block-heading fs-h1"><?php echo esc_html( fuda_signworks_t( 'hero_h1_a' ) ); ?><span class="fs-circle"><?php echo esc_html( fuda_signworks_t( 'hero_h1_b' ) ); ?><?php echo fuda_signworks_icon( 'ellipse' ); ?></span><?php echo esc_html( fuda_signworks_t( 'hero_h1_c' ) ); ?></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"fs-lead"} -->
<p class="fs-lead"><?php echo esc_html( fuda_signworks_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"fs-hero__actions","layout":{"type":"default"}} -->
<div class="wp-block-group fs-hero__actions"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"fs-btn fs-btn--arrow"} -->
<div class="wp-block-button fs-btn fs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo fuda_signworks_url( '/contact/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'cta_request' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"fs-textlink"} -->
<p class="fs-textlink"><a href="#visit"><?php echo esc_html( fuda_signworks_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-card fs-hero__card","layout":{"type":"default"}} -->
<div class="wp-block-group fs-card fs-hero__card"><!-- wp:html -->
<div class="fs-fade" role="group" aria-roledescription="slideshow">
<figure class="fs-fade__i is-on"><img src="<?php echo fuda_signworks_img( 'p01.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p01' ); ?>" width="1500" height="1200" fetchpriority="high"/></figure>
<figure class="fs-fade__i" aria-hidden="true"><img src="<?php echo fuda_signworks_img( 'p02.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p02' ); ?>" width="1500" height="1200"/></figure>
<figure class="fs-fade__i" aria-hidden="true"><img src="<?php echo fuda_signworks_img( 'p03.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p03' ); ?>" width="1500" height="1200"/></figure>
</div>
<div class="fs-strip">
<div class="fs-strip__row"><p class="fs-strip__meta"><span><?php echo esc_html( fuda_signworks_t( 'hero_note_label' ) ); ?></span> <span class="fs-strip__date"><?php echo esc_html( fuda_signworks_t( 'hero_note_date' ) ); ?></span></p>
<div class="fs-strip__ctl"><button type="button" class="fs-pause" aria-pressed="false" aria-label="<?php echo fuda_signworks_a( 'hero_pause' ); ?>"><span></span><span></span></button><span class="fs-dots"><button type="button" class="fs-dot is-on" data-i="0" aria-label="<?php echo fuda_signworks_a( 'hero_dot1' ); ?>"></button><button type="button" class="fs-dot" data-i="1" aria-label="<?php echo fuda_signworks_a( 'hero_dot2' ); ?>"></button><button type="button" class="fs-dot" data-i="2" aria-label="<?php echo fuda_signworks_a( 'hero_dot3' ); ?>"></button></span></div></div>
<div class="fs-strip__titles"><p class="fs-strip__t is-on"><?php echo esc_html( fuda_signworks_t( 'hero_cap1' ) ); ?></p><p class="fs-strip__t" aria-hidden="true"><?php echo esc_html( fuda_signworks_t( 'hero_cap2' ) ); ?></p><p class="fs-strip__t" aria-hidden="true"><?php echo esc_html( fuda_signworks_t( 'hero_cap3' ) ); ?></p></div>
<div class="fs-strip__track" aria-hidden="true"><span></span></div>
</div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-in fs-cards","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in fs-cards"><!-- wp:html -->
<a class="fs-mini" href="#survey-day"><img src="<?php echo fuda_signworks_img( 'p04.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p04' ); ?>" width="96" height="96"/><span class="fs-mini__t"><span class="fs-mini__k"><?php echo esc_html( fuda_signworks_t( 'card1_label' ) ); ?></span><span class="fs-mini__h"><?php echo esc_html( fuda_signworks_t( 'card1_title' ) ); ?></span><span class="fs-mini__p"><?php echo esc_html( fuda_signworks_t( 'card1_line' ) ); ?></span></span><?php echo fuda_signworks_icon( 'arrow' ); ?></a>
<a class="fs-mini" href="#samples"><img src="<?php echo fuda_signworks_img( 'p05.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p05' ); ?>" width="96" height="96"/><span class="fs-mini__t"><span class="fs-mini__k"><?php echo esc_html( fuda_signworks_t( 'card2_label' ) ); ?></span><span class="fs-mini__h"><?php echo esc_html( fuda_signworks_t( 'card2_title' ) ); ?></span><span class="fs-mini__p"><?php echo esc_html( fuda_signworks_t( 'card2_line' ) ); ?></span></span><?php echo fuda_signworks_icon( 'arrow' ); ?></a>
<a class="fs-mini" href="#request"><img src="<?php echo fuda_signworks_img( 'p06.webp' ); ?>" alt="<?php echo fuda_signworks_a( 'alt_p06' ); ?>" width="96" height="96"/><span class="fs-mini__t"><span class="fs-mini__k"><?php echo esc_html( fuda_signworks_t( 'card3_label' ) ); ?></span><span class="fs-mini__h"><?php echo esc_html( fuda_signworks_t( 'card3_title' ) ); ?></span><span class="fs-mini__p"><?php echo esc_html( fuda_signworks_t( 'card3_line' ) ); ?></span></span><?php echo fuda_signworks_icon( 'arrow' ); ?></a>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
