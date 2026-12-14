<?php
/**
 * Title: Home: the one commission block
 * Slug: mihon-studio/front-commission
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Chip-word composition Commission / the round., a paragraph, three ruled lines and the single solid white pill that books a deck audit.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"commission","align":"full","className":"mh-sec mh-sec--comm","layout":{"type":"default"}} -->
<section id="commission" class="wp-block-group alignfull mh-sec mh-sec--comm"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-comm__words","layout":{"type":"default"}} -->
<div class="wp-block-group mh-comm__words"><!-- wp:paragraph {"className":"mh-w mh-w--c1 mh-w--xl"} -->
<p class="mh-w mh-w--c1 mh-w--xl"><?php echo esc_html( mihon_studio_t( 'comm_w1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-w mh-w--c2 mh-w--lg mh-chip-m mh-chip-v"} -->
<p class="mh-w mh-w--c2 mh-w--lg mh-chip-m mh-chip-v"><?php echo esc_html( mihon_studio_t( 'comm_w3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-w mh-w--c3 mh-w--xl mh-chip-m"} -->
<p class="mh-w mh-w--c3 mh-w--xl mh-chip-m"><?php echo esc_html( mihon_studio_t( 'comm_w2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-comm__row","layout":{"type":"default"}} -->
<div class="wp-block-group mh-comm__row"><!-- wp:group {"className":"mh-comm__l","layout":{"type":"default"}} -->
<div class="wp-block-group mh-comm__l"><!-- wp:paragraph {"className":"mh-prose","fontSize":"lead"} -->
<p class="mh-prose has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'comm_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mh-lines","layout":{"type":"default"}} -->
<div class="wp-block-group mh-lines"><!-- wp:paragraph {"className":"mh-line"} -->
<p class="mh-line"><?php echo esc_html( mihon_studio_t( 'comm_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-line"} -->
<p class="mh-line"><?php echo esc_html( mihon_studio_t( 'comm_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-line"} -->
<p class="mh-line"><?php echo esc_html( mihon_studio_t( 'comm_l3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-comm__cta","layout":{"type":"default"}} -->
<div class="wp-block-group mh-comm__cta"><!-- wp:buttons {"className":"mh-btns"} -->
<div class="wp-block-buttons mh-btns"><!-- wp:button {"className":"mh-btn mh-btn--white"} -->
<div class="wp-block-button mh-btn mh-btn--white"><a class="wp-block-button__link wp-element-button" href="/commission/"><?php echo esc_html( mihon_studio_t( 'cta_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"mh-comm__mail"} -->
<p class="mh-comm__mail"><?php echo esc_html( mihon_studio_t( 'comm_or' ) ); ?> <a href="mailto:commission@mihon-studio.example">commission@mihon-studio.example</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
