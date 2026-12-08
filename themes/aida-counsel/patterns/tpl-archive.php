<?php
/**
 * Title: Template: notes list
 * Slug: aida-counsel/tpl-archive
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts page, category and tag archive: caps page head and the posts as uneven-width tiles with the caption below each photograph.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-head"><!-- wp:group {"className":"ac-in ac-head__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-head__in"><!-- wp:paragraph {"className":"ac-micro"} -->
<p class="ac-micro"><?php echo esc_html( aida_counsel_t( 'nav_notes' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"ac-h1 ac-h1--inner"} -->
<h1 class="wp-block-heading ac-h1 ac-h1--inner has-xx-large-font-size"><span class="ac-line"><?php echo esc_html( aida_counsel_t( 'notes_1a' ) ); ?> <span class="ac-small"><?php echo esc_html( aida_counsel_t( 'notes_1b' ) ); ?></span></span><span class="ac-line"><?php echo esc_html( aida_counsel_t( 'notes_2a' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-lede"} -->
<p class="ac-lede"><?php echo esc_html( aida_counsel_t( 'notes_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ac-sec ac-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-listing"><!-- wp:group {"className":"ac-band__head","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__head"><!-- wp:heading {"level":2,"fontSize":"band","className":"ac-band__word sp-reveal sp-reveal--mask"} -->
<h2 class="wp-block-heading ac-band__word sp-reveal sp-reveal--mask has-band-font-size"><?php echo esc_html( aida_counsel_t( 'notes_word' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-band__label"} -->
<p class="ac-band__label"><?php echo esc_html( aida_counsel_t( 'notes_label' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ac-qtiles"} -->
<div class="wp-block-query ac-qtiles"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"ac-tile","layout":{"type":"default"}} -->
<div class="wp-block-group ac-tile"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"ac-tile__photo"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"ac-tile__t"} /-->
<!-- wp:post-terms {"term":"category","className":"ac-tile__c"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( aida_counsel_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
