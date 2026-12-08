<?php
/**
 * Title: Front: who we are
 * Slug: ondo-partners/front-intro
 * Categories: ondo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: White section with a centred hairline Latin section word and a small sub-label, then two narrative columns about the partnership.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"on-sec on-intro","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-sec on-intro"><!-- wp:group {"className":"on-in on-in--1000","layout":{"type":"default"}} -->
<div class="wp-block-group on-in on-in--1000"><!-- wp:group {"className":"on-head","layout":{"type":"default"}} -->
<div class="wp-block-group on-head"><!-- wp:heading {"level":2,"className":"on-word sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading on-word sp-reveal sp-reveal--up"><?php echo esc_html( ondo_partners_t( 'intro_word' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"on-sub"} -->
<p class="on-sub"><?php echo esc_html( ondo_partners_t( 'intro_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-cols sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group on-cols sp-stagger"><!-- wp:group {"className":"on-col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group on-col sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"on-lead"} -->
<p class="on-lead"><?php echo esc_html( ondo_partners_t( 'intro_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group on-col sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"on-lead"} -->
<p class="on-lead"><?php echo esc_html( ondo_partners_t( 'intro_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"on-more"} -->
<p class="on-more"><a href="/about/"><?php echo esc_html( ondo_partners_t( 'intro_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
