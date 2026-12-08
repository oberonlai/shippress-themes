<?php
/**
 * Title: Template: single post
 * Slug: ondo-partners/tpl-single
 * Categories: ondo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post: cover head, the post and the way back to the notes.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"on-cover","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-cover"><!-- wp:group {"className":"on-cover__text","layout":{"type":"default"}} -->
<div class="wp-block-group on-cover__text"><!-- wp:paragraph {"className":"on-label"} -->
<p class="on-label"><?php echo esc_html( get_the_date( "Y.m.d" ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:post-title {"level":1,"fontSize":"xx-large","className":"on-h1 on-h1--inner"} /--><!-- wp:paragraph {"className":"on-lede"} -->
<p class="on-lede"><?php echo esc_html( ondo_partners_t( 'tpl_single_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-cover__field sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group on-cover__field sp-parallax"><!-- wp:html -->
<div class="sp-parallax__layer on-ghost on-ghost--cover" aria-hidden="true"><span class="on-ghost__w on-ghost__w--a">NOTES</span><span class="on-ghost__w on-ghost__w--f">THE DESK</span></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"on-sec on-single","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-sec on-single"><!-- wp:group {"className":"on-in on-in--760","layout":{"type":"constrained"}} -->
<div class="wp-block-group on-in on-in--760"><!-- wp:post-content {"layout":{"type":"constrained"}} /-->
<!-- wp:paragraph {"className":"on-more"} -->
<p class="on-more"><a href="/journal/"><?php echo esc_html( ondo_partners_t( 'tpl_back_notes' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
