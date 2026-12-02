<?php
/**
 * Title: Page: enrol
 * Slug: toki-workshops/page-enrol
 * Categories: toki-workshops
 * Keywords: workshop, landing
 * Viewport Width: 1440
 * Description: Booking page: cohort rows, the fee panel, the six enrolment steps, payment notes, questions and the booking form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"tk-phead tk-mw","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead tk-mw"><!-- wp:group {"className":"tk-wide tk-mw__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-mw__in"><!-- wp:html -->
<figure class="tk-mw__win"><img src="<?php echo toki_workshops_img( 'p14.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p14' ); ?>" width="1200" height="800" style="object-position:50% 58%" fetchpriority="high"/></figure>
<!-- /wp:html --><!-- wp:group {"className":"tk-mw__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-mw__panel"><!-- wp:heading {"level":1,"className":"tk-h1 tk-h1--page"} -->
<h1 class="wp-block-heading tk-h1 tk-h1--page"><?php echo esc_html( toki_workshops_t( 'en_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-mw__sub"} -->
<p class="tk-mw__sub"><?php echo esc_html( toki_workshops_t( 'en_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="tk-mw__idx"><a class="tk-seg tk-seg--1" href="#dates"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'seg1_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'seg1_d' ) ); ?></span></a><a class="tk-seg tk-seg--2" href="#dates"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'seg2_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'seg2_d' ) ); ?></span></a><a class="tk-seg tk-seg--3" href="#dates"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'seg3_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'seg3_d' ) ); ?></span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page tk-sec--tight","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-sec tk-sec--page tk-sec--tight"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:paragraph {"className":"tk-lead"} -->
<p class="tk-lead"><?php echo esc_html( toki_workshops_t( 'en_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--night","tagName":"section","align":"full","anchor":"dates","layout":{"type":"default"}} -->
<section id="dates" class="wp-block-group alignfull tk-sec tk-sec--night"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Dates"><span class="sp-reveal sp-reveal--up" aria-hidden="true">D</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">a</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">t</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">s</span></p>
<!-- /wp:html --><!-- wp:heading {"className":"tk-h2 tk-h2--light"} -->
<h2 class="wp-block-heading tk-h2 tk-h2--light"><?php echo esc_html( toki_workshops_t( 'dates_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-lead tk-lead--light"} -->
<p class="tk-lead tk-lead--light"><?php echo esc_html( toki_workshops_t( 'dates_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-rows tk-rows--night","layout":{"type":"default"}} -->
<div class="wp-block-group tk-rows tk-rows--night"><!-- wp:group {"className":"tk-row tk-row--night","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--night"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'coh1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'coh1_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tk-row__s"} -->
<p class="tk-row__s"><?php echo esc_html( toki_workshops_t( 'coh1_s' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tk-arrow tk-arrow--night" href="#enrol" aria-label="<?php echo toki_workshops_a( 'arrow_enrol' ); ?>"><?php echo toki_workshops_icon( 'arrow' ); ?></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--night","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--night"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'coh2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'coh2_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tk-row__s"} -->
<p class="tk-row__s"><?php echo esc_html( toki_workshops_t( 'coh2_s' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tk-arrow tk-arrow--night" href="#enrol" aria-label="<?php echo toki_workshops_a( 'arrow_enrol' ); ?>"><?php echo toki_workshops_icon( 'arrow' ); ?></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--night","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--night"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'coh3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'coh3_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tk-row__s"} -->
<p class="tk-row__s"><?php echo esc_html( toki_workshops_t( 'coh3_s' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="tk-arrow tk-arrow--night" href="#enrol" aria-label="<?php echo toki_workshops_a( 'arrow_enrol' ); ?>"><?php echo toki_workshops_icon( 'arrow' ); ?></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-sec tk-sec--cream","tagName":"section","align":"full","anchor":"fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull tk-sec tk-sec--cream"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Fees"><span class="sp-reveal sp-reveal--up" aria-hidden="true">F</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">s</span></p>
<!-- /wp:html --><!-- wp:heading {"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'fees_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tk-feepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-feepanel"><!-- wp:html -->
<div class="tk-fee"><p class="tk-fee__l"><?php echo esc_html( toki_workshops_t( 'fee1_l' ) ); ?></p><span class="tk-fee__dots" aria-hidden="true"></span><p class="tk-fee__v"><span class="tk-fee__n"><?php echo esc_html( toki_workshops_t( 'fee1_v' ) ); ?></span> <span class="tk-fee__u"><?php echo esc_html( toki_workshops_t( 'fee1_u' ) ); ?></span></p></div>
<!-- /wp:html --><!-- wp:html -->
<div class="tk-fee"><p class="tk-fee__l"><?php echo esc_html( toki_workshops_t( 'fee2_l' ) ); ?></p><span class="tk-fee__dots" aria-hidden="true"></span><p class="tk-fee__v"><span class="tk-fee__n"><?php echo esc_html( toki_workshops_t( 'fee2_v' ) ); ?></span> <span class="tk-fee__u"><?php echo esc_html( toki_workshops_t( 'fee2_u' ) ); ?></span></p></div>
<!-- /wp:html --><!-- wp:html -->
<div class="tk-fee"><p class="tk-fee__l"><?php echo esc_html( toki_workshops_t( 'fee3_l' ) ); ?></p><span class="tk-fee__dots" aria-hidden="true"></span><p class="tk-fee__v"><span class="tk-fee__n"><?php echo esc_html( toki_workshops_t( 'fee3_v' ) ); ?></span> <span class="tk-fee__u"><?php echo esc_html( toki_workshops_t( 'fee3_u' ) ); ?></span></p></div>
<!-- /wp:html --><!-- wp:html -->
<div class="tk-fee"><p class="tk-fee__l"><?php echo esc_html( toki_workshops_t( 'fee4_l' ) ); ?></p><span class="tk-fee__dots" aria-hidden="true"></span><p class="tk-fee__v"><span class="tk-fee__n"><?php echo esc_html( toki_workshops_t( 'fee4_v' ) ); ?></span> <span class="tk-fee__u"><?php echo esc_html( toki_workshops_t( 'fee4_u' ) ); ?></span></p></div>
<!-- /wp:html --><!-- wp:html -->
<div class="tk-fee"><p class="tk-fee__l"><?php echo esc_html( toki_workshops_t( 'fee5_l' ) ); ?></p><span class="tk-fee__dots" aria-hidden="true"></span><p class="tk-fee__v"><span class="tk-fee__n"><?php echo esc_html( toki_workshops_t( 'fee5_v' ) ); ?></span> <span class="tk-fee__u"><?php echo esc_html( toki_workshops_t( 'fee5_u' ) ); ?></span></p></div>
<!-- /wp:html --><!-- wp:html -->
<div class="tk-fee"><p class="tk-fee__l"><?php echo esc_html( toki_workshops_t( 'fee6_l' ) ); ?></p><span class="tk-fee__dots" aria-hidden="true"></span><p class="tk-fee__v"><span class="tk-fee__n"><?php echo esc_html( toki_workshops_t( 'fee6_v' ) ); ?></span> <span class="tk-fee__u"><?php echo esc_html( toki_workshops_t( 'fee6_u' ) ); ?></span></p></div>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tk-note"} -->
<p class="tk-note"><?php echo esc_html( toki_workshops_t( 'fees_n1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-note"} -->
<p class="tk-note"><?php echo esc_html( toki_workshops_t( 'fees_n2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-sec tk-sec--page","tagName":"section","align":"full","anchor":"process","layout":{"type":"default"}} -->
<section id="process" class="wp-block-group alignfull tk-sec tk-sec--page"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Process"><span class="sp-reveal sp-reveal--up" aria-hidden="true">P</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">r</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">o</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">c</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">s</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">s</span></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'en_pr_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-p tk-p--wide"} -->
<p class="tk-p tk-p--wide"><?php echo esc_html( toki_workshops_t( 'en_pr_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-rows","layout":{"type":"default"}} -->
<div class="wp-block-group tk-rows"><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'en_st1_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'en_st1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'en_st2_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'en_st2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'en_st3_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'en_st3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'en_st4_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'en_st4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'en_st5_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'en_st5_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-row tk-row--long tk-row--step","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--long tk-row--step"><!-- wp:paragraph {"className":"tk-row__d"} -->
<p class="tk-row__d"><?php echo esc_html( toki_workshops_t( 'en_st6_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-row__t","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row__t"><!-- wp:paragraph {"className":"tk-row__h"} -->
<p class="tk-row__h"><?php echo esc_html( toki_workshops_t( 'en_st6_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page tk-sec--cream","tagName":"section","align":"full","anchor":"payment","layout":{"type":"default"}} -->
<section id="payment" class="wp-block-group alignfull tk-sec tk-sec--page tk-sec--cream"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Payment"><span class="sp-reveal sp-reveal--up" aria-hidden="true">P</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">a</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">y</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">m</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">n</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">t</span></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'en_pay_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'en_pay_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec","tagName":"section","align":"full","anchor":"faq","layout":{"type":"default"}} -->
<section id="faq" class="wp-block-group alignfull tk-sec"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="FAQ"><span class="sp-reveal sp-reveal--up" aria-hidden="true">F</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">A</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">Q</span></p>
<!-- /wp:html --><!-- wp:heading {"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'faq_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"tk-faq","layout":{"type":"default"}} -->
<div class="wp-block-group tk-faq"><!-- wp:details {"className":"tk-faq__i"} -->
<details class="wp-block-details tk-faq__i"><summary><?php echo esc_html( toki_workshops_t( 'faq1_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( toki_workshops_t( 'faq1_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"tk-faq__i"} -->
<details class="wp-block-details tk-faq__i"><summary><?php echo esc_html( toki_workshops_t( 'faq2_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( toki_workshops_t( 'faq2_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"tk-faq__i"} -->
<details class="wp-block-details tk-faq__i"><summary><?php echo esc_html( toki_workshops_t( 'faq3_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( toki_workshops_t( 'faq3_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"tk-faq__i"} -->
<details class="wp-block-details tk-faq__i"><summary><?php echo esc_html( toki_workshops_t( 'faq4_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( toki_workshops_t( 'faq4_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"tk-faq__i"} -->
<details class="wp-block-details tk-faq__i"><summary><?php echo esc_html( toki_workshops_t( 'faq5_q' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( toki_workshops_t( 'faq5_a' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"tk-sec tk-sec--page","tagName":"section","align":"full","anchor":"enrol","layout":{"type":"default"}} -->
<section id="enrol" class="wp-block-group alignfull tk-sec tk-sec--page"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Enrol"><span class="sp-reveal sp-reveal--up" aria-hidden="true">E</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">n</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">r</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">o</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">l</span></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'en_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'en_p' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":""} -->
<div class="wp-block-buttons "><!-- wp:button {"className":"tk-btn"} -->
<div class="wp-block-button tk-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_attr( 'mailto:' . toki_workshops_t( 'email' ) . '?subject=' . rawurlencode( toki_workshops_t( 'booking_subject' ) ) ); ?>"><?php echo esc_html( toki_workshops_t( 'booking_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
