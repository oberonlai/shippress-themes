<?php
/**
 * Title: Page: Checks
 * Slug: tejun-check/page-checks
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: Checks page: dark head on a stone arc, the full twelve-check tick-square sheet in dotted columns, one section per group, a parallax floor band and the arrow-tab button.
 */
?>
<!-- wp:group {"className":"tj-pagehead tj-dark","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead tj-dark"><!-- wp:html -->
<div class="tj-arcwrap tj-pagehead__arcwrap sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><div class="tj-arc tj-arc--stone"></div></div></div>
<div class="tj-discwrap tj-pagehead__disc sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><span class="tj-disc tj-disc--rust"></span></div></div>
<!-- /wp:html --><!-- wp:group {"className":"tj-in tj-pagehead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-pagehead__grid"><!-- wp:group {"className":"tj-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group tj-pagehead__text"><!-- wp:paragraph {"className":"tj-eyebrow"} -->
<p class="tj-eyebrow"><?php echo esc_html( tejun_check_t( 'nav_checks_page' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-h1"} -->
<h1 class="wp-block-heading tj-h1"><?php echo esc_html( tejun_check_t( 'ck_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead"} -->
<p class="tj-lead"><?php echo esc_html( tejun_check_t( 'ck_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-pagehead__photo"} -->
<figure class="wp-block-image size-full tj-pagehead__photo"><img src="<?php echo tejun_check_img( 'p05-guard-latch.webp' ); ?>" alt="<?php echo esc_attr( tejun_check_t( 'alt_p05' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone tj-sec--sheet","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone tj-sec--sheet"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:html -->
<p class="tj-slash"><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M2 1 10 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg><span><?php echo esc_html( tejun_check_t( 'ck_cap' ) ); ?></span><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M10 1 2 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h2 tj-h2--c"} -->
<h2 class="wp-block-heading tj-h2 tj-h2--c"><?php echo esc_html( tejun_check_t( 'ck_h_sheet' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sheet tj-checks__sheet tj-checks__sheet--solo","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sheet tj-checks__sheet tj-checks__sheet--solo"><!-- wp:group {"className":"tj-checks__cols","layout":{"type":"default"}} -->
<div class="wp-block-group tj-checks__cols"><!-- wp:group {"className":"tj-checks__col sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group tj-checks__col sp-stagger"><!-- wp:group {"className":"tj-group sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-group sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"tj-h3"} -->
<h3 class="wp-block-heading tj-h3"><?php echo esc_html( tejun_check_t( 'g1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g1_a' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g1_b' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-group sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-group sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"tj-h3"} -->
<h3 class="wp-block-heading tj-h3"><?php echo esc_html( tejun_check_t( 'g2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g2_a' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g2_b' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-group sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-group sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"tj-h3"} -->
<h3 class="wp-block-heading tj-h3"><?php echo esc_html( tejun_check_t( 'g3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g3_a' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g3_b' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-checks__col sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group tj-checks__col sp-stagger"><!-- wp:group {"className":"tj-group sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-group sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"tj-h3"} -->
<h3 class="wp-block-heading tj-h3"><?php echo esc_html( tejun_check_t( 'g4_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g4_a' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g4_b' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-group sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-group sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"tj-h3"} -->
<h3 class="wp-block-heading tj-h3"><?php echo esc_html( tejun_check_t( 'g5_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g5_a' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g5_b' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-group sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-group sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"tj-h3"} -->
<h3 class="wp-block-heading tj-h3"><?php echo esc_html( tejun_check_t( 'g6_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g6_a' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'g6_b' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ck_h_g1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ck_h_g2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ck_h_g3' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ck_h_g4' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g4_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g4_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ck_h_g5' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g5_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g5_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-sec__img"} -->
<figure class="wp-block-image size-full tj-sec__img"><img src="<?php echo tejun_check_img( 'p07-sight-glass.webp' ); ?>" alt="<?php echo esc_attr( tejun_check_t( 'alt_p07' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ck_h_g6' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g6_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_g6_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:cover {"url":"<?php echo tejun_check_img( 'p09-floor-dawn.webp' ); ?>","dimRatio":0,"minHeight":560,"minHeightUnit":"px","isDark":false,"align":"full","className":"tj-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-light tj-band sp-parallax" style="min-height:560px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( tejun_check_t( 'alt_p09' ) ); ?>" src="<?php echo tejun_check_img( 'p09-floor-dawn.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"tj-band__card","layout":{"type":"default"}} -->
<div class="wp-block-group tj-band__card"><!-- wp:html -->
<p class="tj-slash"><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M2 1 10 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg><span><?php echo esc_html( tejun_check_t( 'band_cap' ) ); ?></span><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M10 1 2 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg></p>
<!-- /wp:html --><!-- wp:paragraph {"className":"tj-band__t"} -->
<p class="tj-band__t"><?php echo esc_html( tejun_check_t( 'band_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ck_h_ok' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_ok_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_ok_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ck_h_add' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_add_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ck_add_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-endcta","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-endcta"><!-- wp:group {"className":"tj-in tj-endcta__in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-endcta__in"><!-- wp:paragraph {"className":"tj-endcta__t"} -->
<p class="tj-endcta__t"><?php echo esc_html( tejun_check_t( 'end_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tj-btn" href="<?php echo tejun_check_url( '/early-access/' ); ?>"><span class="tj-btn__flag"><?php echo esc_html( tejun_check_t( 'cta_flag' ) ); ?></span><span class="tj-btn__label"><?php echo esc_html( tejun_check_t( 'cta' ) ); ?></span><span class="tj-btn__tab" aria-hidden="true"><svg viewBox="0 0 12 12" width="8" height="8" aria-hidden="true" focusable="false"><path d="M4 1.5 8.5 6 4 10.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
