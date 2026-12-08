<?php
/**
 * Title: Template: page not found
 * Slug: aida-counsel/tpl-404
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: 404: caps page head with a short sentence and links to the method, the casebook and the prep call.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-head"><!-- wp:group {"className":"ac-in ac-head__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-head__in"><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"ac-h1 ac-h1--inner"} -->
<h1 class="wp-block-heading ac-h1 ac-h1--inner has-xx-large-font-size"><span class="ac-line"><?php echo esc_html( aida_counsel_t( 'e404_1a' ) ); ?> <span class="ac-small"><?php echo esc_html( aida_counsel_t( 'e404_1b' ) ); ?></span></span><span class="ac-line"><?php echo esc_html( aida_counsel_t( 'e404_2a' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-lede"} -->
<p class="ac-lede"><?php echo esc_html( aida_counsel_t( 'tpl_404_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-textlink"} -->
<p class="ac-textlink"><a href="/method/"><?php echo esc_html( aida_counsel_t( 'nav_method' ) ); ?></a> · <a href="/casebook/"><?php echo esc_html( aida_counsel_t( 'nav_casebook' ) ); ?></a> · <a href="/prep-call/"><?php echo esc_html( aida_counsel_t( 'cta_book' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
