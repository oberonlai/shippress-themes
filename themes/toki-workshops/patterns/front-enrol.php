<?php
/**
 * Title: Home: the one enrolment block
 * Slug: toki-workshops/front-enrol
 * Categories: toki-workshops
 * Keywords: workshop, landing
 * Viewport Width: 1440
 * Description: Night band with a framed photo (slow parallax) and a solid vermilion panel that overlaps its lower edge: heading, one line and the Take a place button.
 */
?>
<!-- wp:group {"className":"tk-sec tk-sec--night tk-sec--enrol","tagName":"section","align":"full","anchor":"enrol","layout":{"type":"default"}} -->
<section id="enrol" class="wp-block-group alignfull tk-sec tk-sec--night tk-sec--enrol"><!-- wp:group {"className":"tk-in tk-enrol__stage","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in tk-enrol__stage"><!-- wp:group {"className":"tk-enrol__win sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group tk-enrol__win sp-parallax"><!-- wp:html -->
<figure class="tk-enrol__img"><img src="<?php echo toki_workshops_img( 'p14.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p14' ); ?>" width="1040" height="693"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tk-enrol__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-enrol__panel"><!-- wp:html -->
<p class="tk-word sp-stagger tk-word--light" role="img" aria-label="Enrol"><span class="sp-reveal sp-reveal--up" aria-hidden="true">E</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">n</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">r</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">o</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">l</span></p>
<!-- /wp:html --><!-- wp:heading {"className":"tk-h2 tk-h2--on-red"} -->
<h2 class="wp-block-heading tk-h2 tk-h2--on-red"><?php echo esc_html( toki_workshops_t( 'enrol_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-lead tk-lead--light"} -->
<p class="tk-lead tk-lead--light"><?php echo esc_html( toki_workshops_t( 'enrol_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tk-enrol__act","layout":{"type":"default"}} -->
<div class="wp-block-group tk-enrol__act"><!-- wp:buttons {"className":""} -->
<div class="wp-block-buttons "><!-- wp:button {"className":"tk-btn tk-btn--white"} -->
<div class="wp-block-button tk-btn tk-btn--white"><a class="wp-block-button__link wp-element-button" href="<?php echo toki_workshops_url( '/enrol/' ); ?>"><?php echo esc_html( toki_workshops_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"tk-textlink"} -->
<p class="tk-textlink"><a href="<?php echo toki_workshops_url( '/contact/' ); ?>"><?php echo esc_html( toki_workshops_t( 'enrol_ask' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
