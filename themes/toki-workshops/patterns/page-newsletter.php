<?php
/**
 * Title: Page: waitlist
 * Slug: toki-workshops/page-newsletter
 * Categories: toki-workshops
 * Keywords: workshop, landing
 * Viewport Width: 1440
 * Description: Waitlist page: mini photo window head, what you receive, the newsletter slot and the privacy paragraph.
 */
?>
<!-- wp:group {"className":"tk-phead tk-mw","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead tk-mw"><!-- wp:group {"className":"tk-wide tk-mw__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-mw__in"><!-- wp:html -->
<figure class="tk-mw__win"><img src="<?php echo toki_workshops_img( 'p16.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p16' ); ?>" width="832" height="950" style="object-position:50% 50%" fetchpriority="high"/></figure>
<!-- /wp:html --><!-- wp:group {"className":"tk-mw__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-mw__panel"><!-- wp:heading {"level":1,"className":"tk-h1 tk-h1--page"} -->
<h1 class="wp-block-heading tk-h1 tk-h1--page"><?php echo esc_html( toki_workshops_t( 'nl_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-mw__sub"} -->
<p class="tk-mw__sub"><?php echo esc_html( toki_workshops_t( 'nl_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="tk-mw__idx"><a class="tk-seg tk-seg--1" href="#receive"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'nl_i1_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'nl_i1_d' ) ); ?></span></a><a class="tk-seg tk-seg--2" href="#join"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'nl_i2_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'nl_i2_d' ) ); ?></span></a><a class="tk-seg tk-seg--3" href="#address"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'nl_i3_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'nl_i3_d' ) ); ?></span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page","tagName":"section","align":"full","anchor":"receive","layout":{"type":"default"}} -->
<section id="receive" class="wp-block-group alignfull tk-sec tk-sec--page"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Letter"><span class="sp-reveal sp-reveal--up" aria-hidden="true">L</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">t</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">t</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">r</span></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'nl_r_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-lead"} -->
<p class="tk-lead"><?php echo esc_html( toki_workshops_t( 'nl_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'nl_r_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page tk-sec--cream","tagName":"section","align":"full","anchor":"join","layout":{"type":"default"}} -->
<section id="join" class="wp-block-group alignfull tk-sec tk-sec--page tk-sec--cream"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="Join"><span class="sp-reveal sp-reveal--up" aria-hidden="true">J</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">o</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">i</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">n</span></p>
<!-- /wp:html --><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => toki_workshops_t( 'email' ),
	'label'   => toki_workshops_t( 'forms_email' ),
	'submit'  => toki_workshops_t( 'forms_subscribe' ),
	'notice'  => toki_workshops_t( 'forms_mail_notice' ),
	'subject' => toki_workshops_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page","tagName":"section","align":"full","anchor":"address","layout":{"type":"default"}} -->
<section id="address" class="wp-block-group alignfull tk-sec tk-sec--page"><!-- wp:group {"className":"tk-in tk-col","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-col"><!-- wp:heading {"level":2,"className":"tk-h2"} -->
<h2 class="wp-block-heading tk-h2"><?php echo esc_html( toki_workshops_t( 'nl_a_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-p"} -->
<p class="tk-p"><?php echo esc_html( toki_workshops_t( 'nl_a_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
