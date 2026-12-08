<?php
/**
 * Title: Template: search results
 * Slug: aida-counsel/tpl-search
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Search results: caps page head, the search field and the matches as ruled rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-head"><!-- wp:group {"className":"ac-in ac-head__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-head__in"><!-- wp:paragraph {"className":"ac-micro"} -->
<p class="ac-micro"><?php echo esc_html( aida_counsel_t( 'nav_notes' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"ac-h1 ac-h1--inner"} -->
<h1 class="wp-block-heading ac-h1 ac-h1--inner has-xx-large-font-size"><span class="ac-line"><?php echo esc_html( aida_counsel_t( 'search_1a' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","className":"ac-search"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ac-sec ac-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-listing"><!-- wp:group {"className":"ac-in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in"><!-- wp:query {"queryId":2,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ac-qrows"} -->
<div class="wp-block-query ac-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"ac-qrow","layout":{"type":"default"}} -->
<div class="wp-block-group ac-qrow"><!-- wp:post-title {"isLink":true,"level":2,"className":"ac-qrow__t"} /-->
<!-- wp:post-excerpt {"excerptLength":26} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( aida_counsel_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
