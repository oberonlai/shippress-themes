<?php
/**
 * Title: Home: the one request panel
 * Slug: fuda-signworks/front-request
 * Categories: fuda-signworks
 * Keywords: signage, request, survey
 * Viewport Width: 1440
 * Description: A susutake panel with the section word and two lines on the left, three facts and a white pill to the contact page on the right.
 */
?>
<!-- wp:group {"className":"fs-sec fs-request","tagName":"section","align":"full","anchor":"request","layout":{"type":"default"}} -->
<section id="request" class="wp-block-group alignfull fs-sec fs-request"><!-- wp:group {"className":"fs-in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in"><!-- wp:group {"className":"fs-panel","layout":{"type":"default"}} -->
<div class="wp-block-group fs-panel"><!-- wp:group {"className":"fs-panel__l","layout":{"type":"default"}} -->
<div class="wp-block-group fs-panel__l"><!-- wp:group {"className":"fs-word","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word"><!-- wp:heading {"level":2,"className":"fs-h2 fs-h2--light"} -->
<h2 class="wp-block-heading fs-h2 fs-h2--light"><?php echo esc_html( fuda_signworks_t( 'request_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-p fs-p--light"} -->
<p class="fs-p fs-p--light"><?php echo esc_html( fuda_signworks_t( 'request_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-panel__r","layout":{"type":"default"}} -->
<div class="wp-block-group fs-panel__r"><!-- wp:paragraph {"className":"fs-fact"} -->
<p class="fs-fact"><span class="fs-fact__k"><?php echo esc_html( fuda_signworks_t( 'request_f1_k' ) ); ?></span><?php echo esc_html( fuda_signworks_t( 'request_f1_v' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-fact"} -->
<p class="fs-fact"><span class="fs-fact__k"><?php echo esc_html( fuda_signworks_t( 'request_f2_k' ) ); ?></span><?php echo esc_html( fuda_signworks_t( 'request_f2_v' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"fs-fact"} -->
<p class="fs-fact"><span class="fs-fact__k"><?php echo esc_html( fuda_signworks_t( 'request_f3_k' ) ); ?></span><?php echo esc_html( fuda_signworks_t( 'request_f3_v' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"fs-btn fs-btn--white fs-btn--arrow"} -->
<div class="wp-block-button fs-btn fs-btn--white fs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo fuda_signworks_url( '/contact/' ); ?>"><?php echo esc_html( fuda_signworks_t( 'cta_request' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
