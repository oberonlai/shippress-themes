<?php
/**
 * Title: Front: studio intro and counted facts
 * Slug: iroha-identity/front-intro
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Home intro: eyebrow, headline, two paragraphs and four counted facts
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-intro","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-intro"><!-- wp:group {"className":"ii-wrap ii-split","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap ii-split"><!-- wp:group {"className":"ii-intro__text","layout":{"type":"default"}} -->
<div class="wp-block-group ii-intro__text"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'intro_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":2,"className":"ii-h2"} -->
<h2 class="wp-block-heading ii-h2"><?php echo esc_html( iroha_identity_t( 'intro_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'intro_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'intro_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-facts sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ii-facts sp-stagger"><!-- wp:group {"className":"ii-fact sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-fact sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ii-fact__n sp-count"} -->
<p class="ii-fact__n sp-count">2015</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-fact__l"} -->
<p class="ii-fact__l"><?php echo esc_html( iroha_identity_t( 'fact_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-fact sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-fact sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ii-fact__n sp-count"} -->
<p class="ii-fact__n sp-count">64</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-fact__l"} -->
<p class="ii-fact__l"><?php echo esc_html( iroha_identity_t( 'fact_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-fact sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-fact sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ii-fact__n sp-count"} -->
<p class="ii-fact__n sp-count">41</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-fact__l"} -->
<p class="ii-fact__l"><?php echo esc_html( iroha_identity_t( 'fact_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-fact sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ii-fact sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ii-fact__n sp-count"} -->
<p class="ii-fact__n sp-count">7</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-fact__l"} -->
<p class="ii-fact__l"><?php echo esc_html( iroha_identity_t( 'fact_4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
