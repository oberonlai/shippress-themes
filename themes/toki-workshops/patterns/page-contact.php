<?php
/**
 * Title: Page: contact
 * Slug: toki-workshops/page-contact
 * Categories: toki-workshops
 * Keywords: workshop, landing
 * Viewport Width: 1440
 * Description: Contact page: mini photo window head, contact rows, hours and directions, and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"tk-phead tk-mw","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead tk-mw"><!-- wp:group {"className":"tk-wide tk-mw__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-mw__in"><!-- wp:html -->
<figure class="tk-mw__win"><img src="<?php echo toki_workshops_img( 'p04.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p04' ); ?>" width="1200" height="800" style="object-position:50% 62%" fetchpriority="high"/></figure>
<!-- /wp:html --><!-- wp:group {"className":"tk-mw__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-mw__panel"><!-- wp:heading {"level":1,"className":"tk-h1 tk-h1--page"} -->
<h1 class="wp-block-heading tk-h1 tk-h1--page"><?php echo esc_html( toki_workshops_t( 'ct_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-mw__sub"} -->
<p class="tk-mw__sub"><?php echo esc_html( toki_workshops_t( 'ct_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="tk-mw__idx"><a class="tk-seg tk-seg--1" href="#studio"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'ct_i1_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'ct_i1_d' ) ); ?></span></a><a class="tk-seg tk-seg--2" href="#hours"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'ct_i2_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'ct_i2_d' ) ); ?></span></a><a class="tk-seg tk-seg--3" href="#write"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'ct_i3_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'ct_i3_d' ) ); ?></span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page","tagName":"section","align":"full","anchor":"studio","layout":{"type":"default"}} -->
<section id="studio" class="wp-block-group alignfull tk-sec tk-sec--page"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Studio"><span class="sp-reveal sp-reveal--up" aria-hidden="true">S</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">t</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">u</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">d</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">i</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">o</span></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'ct_st_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-lead"} -->
<p class="tk-lead"><?php echo esc_html( toki_workshops_t( 'ct_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-rows","layout":{"type":"default"}} -->
<div class="wp-block-group tk-rows"><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'ct_r1_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'ct_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'ct_r2_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'email' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'ct_r3_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'f_hours_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'ct_r4_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'f_hours_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page tk-sec--cream","tagName":"section","align":"full","anchor":"hours","layout":{"type":"default"}} -->
<section id="hours" class="wp-block-group alignfull tk-sec tk-sec--page tk-sec--cream"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Hours"><span class="sp-reveal sp-reveal--up" aria-hidden="true">H</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">o</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">u</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">r</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">s</span></p>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:heading {"level":3,"className":"tk-h3"} -->
<h3 class="wp-block-heading tk-h3"><?php echo esc_html( toki_workshops_t( 'ct_a_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'ct_a_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"tk-h3"} -->
<h3 class="wp-block-heading tk-h3"><?php echo esc_html( toki_workshops_t( 'ct_b_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'ct_b_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"tk-h3"} -->
<h3 class="wp-block-heading tk-h3"><?php echo esc_html( toki_workshops_t( 'ct_c_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'ct_c_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page","tagName":"section","align":"full","anchor":"write","layout":{"type":"default"}} -->
<section id="write" class="wp-block-group alignfull tk-sec tk-sec--page"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Write"><span class="sp-reveal sp-reveal--up" aria-hidden="true">W</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">r</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">i</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">t</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'ct_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'ct_d_b' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":""} -->
<div class="wp-block-buttons "><!-- wp:button {"className":"tk-btn"} -->
<div class="wp-block-button tk-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_attr( 'mailto:' . toki_workshops_t( 'email' ) . '?subject=' . rawurlencode( toki_workshops_t( 'contact_subject' ) ) ); ?>"><?php echo esc_html( toki_workshops_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
