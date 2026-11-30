<?php
/**
 * Title: Page: About
 * Slug: tejun-check/page-about
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: About page: dark head on a stone arc with a team photograph, a founding note, a tick-square sheet of beliefs, people as dotted rows and a day at the studio.
 */
?>
<!-- wp:group {"className":"tj-pagehead tj-dark","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-pagehead tj-dark"><!-- wp:html -->
<div class="tj-arcwrap tj-pagehead__arcwrap sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><div class="tj-arc tj-arc--stone"></div></div></div>
<div class="tj-discwrap tj-pagehead__disc sp-parallax" aria-hidden="true" style="--sp-par:6%"><div class="sp-parallax__layer"><span class="tj-disc tj-disc--rust"></span></div></div>
<!-- /wp:html --><!-- wp:group {"className":"tj-in tj-pagehead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-pagehead__grid"><!-- wp:group {"className":"tj-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group tj-pagehead__text"><!-- wp:paragraph {"className":"tj-eyebrow"} -->
<p class="tj-eyebrow"><?php echo esc_html( tejun_check_t( 'nav_about' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"tj-h1"} -->
<h1 class="wp-block-heading tj-h1"><?php echo esc_html( tejun_check_t( 'ab_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tj-lead"} -->
<p class="tj-lead"><?php echo esc_html( tejun_check_t( 'ab_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tj-pagehead__photo"} -->
<figure class="wp-block-image size-full tj-pagehead__photo"><img src="<?php echo tejun_check_img( 'p16-team.webp' ); ?>" alt="<?php echo esc_attr( tejun_check_t( 'alt_p16' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ab_h_note' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ab_note_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ab_note_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ab_note_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in"><!-- wp:html -->
<p class="tj-slash"><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M2 1 10 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg><span><?php echo esc_html( tejun_check_t( 'ab_cap' ) ); ?></span><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M10 1 2 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tj-h2 tj-h2--c"} -->
<h2 class="wp-block-heading tj-h2 tj-h2--c"><?php echo esc_html( tejun_check_t( 'ab_h_bel' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sheet tj-sheet--narrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sheet tj-sheet--narrow sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ab_bel_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"tj-ticks"} -->
<ul class="wp-block-list tj-ticks"><!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ab_bel_r2' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ab_bel_r3' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ab_bel_r4' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ab_bel_r5' ) ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html( tejun_check_t( 'ab_bel_r6' ) ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list --><!-- wp:paragraph {"className":"tj-body tj-body--after"} -->
<p class="tj-body tj-body--after"><?php echo esc_html( tejun_check_t( 'ab_bel_after' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ab_h_people' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text"><!-- wp:group {"className":"tj-people sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group tj-people sp-stagger"><!-- wp:group {"className":"tj-person sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-person sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-person__n"} -->
<p class="tj-person__n"><?php echo esc_html( tejun_check_t( 'ab_pa_1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__r"} -->
<p class="tj-person__r"><?php echo esc_html( tejun_check_t( 'ab_pa_1_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__t"} -->
<p class="tj-person__t"><?php echo esc_html( tejun_check_t( 'ab_pa_1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-person sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-person sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-person__n"} -->
<p class="tj-person__n"><?php echo esc_html( tejun_check_t( 'ab_pa_2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__r"} -->
<p class="tj-person__r"><?php echo esc_html( tejun_check_t( 'ab_pa_2_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__t"} -->
<p class="tj-person__t"><?php echo esc_html( tejun_check_t( 'ab_pa_2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-person sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-person sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-person__n"} -->
<p class="tj-person__n"><?php echo esc_html( tejun_check_t( 'ab_pa_3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__r"} -->
<p class="tj-person__r"><?php echo esc_html( tejun_check_t( 'ab_pa_3_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__t"} -->
<p class="tj-person__t"><?php echo esc_html( tejun_check_t( 'ab_pa_3_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-person sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-person sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-person__n"} -->
<p class="tj-person__n"><?php echo esc_html( tejun_check_t( 'ab_pa_4_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__r"} -->
<p class="tj-person__r"><?php echo esc_html( tejun_check_t( 'ab_pa_4_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__t"} -->
<p class="tj-person__t"><?php echo esc_html( tejun_check_t( 'ab_pa_4_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--white"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ab_h_people2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text"><!-- wp:group {"className":"tj-people sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group tj-people sp-stagger"><!-- wp:group {"className":"tj-person sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-person sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-person__n"} -->
<p class="tj-person__n"><?php echo esc_html( tejun_check_t( 'ab_pb_1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__r"} -->
<p class="tj-person__r"><?php echo esc_html( tejun_check_t( 'ab_pb_1_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__t"} -->
<p class="tj-person__t"><?php echo esc_html( tejun_check_t( 'ab_pb_1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-person sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-person sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-person__n"} -->
<p class="tj-person__n"><?php echo esc_html( tejun_check_t( 'ab_pb_2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__r"} -->
<p class="tj-person__r"><?php echo esc_html( tejun_check_t( 'ab_pb_2_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__t"} -->
<p class="tj-person__t"><?php echo esc_html( tejun_check_t( 'ab_pb_2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-person sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-person sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-person__n"} -->
<p class="tj-person__n"><?php echo esc_html( tejun_check_t( 'ab_pb_3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__r"} -->
<p class="tj-person__r"><?php echo esc_html( tejun_check_t( 'ab_pb_3_r' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-person__t"} -->
<p class="tj-person__t"><?php echo esc_html( tejun_check_t( 'ab_pb_3_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tj-sec tj-sec--stone","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tj-sec tj-sec--stone"><!-- wp:group {"className":"tj-in tj-sec__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tj-in tj-sec__grid"><!-- wp:heading {"level":2,"className":"tj-h2"} -->
<h2 class="wp-block-heading tj-h2"><?php echo esc_html( tejun_check_t( 'ab_h_day' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tj-sec__text sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tj-sec__text sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ab_day_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-body"} -->
<p class="tj-body"><?php echo esc_html( tejun_check_t( 'ab_day_p2' ) ); ?></p>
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
