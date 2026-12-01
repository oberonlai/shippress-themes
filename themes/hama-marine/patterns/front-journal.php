<?php
/**
 * Title: Home: journal news rows
 * Slug: hama-marine/front-journal
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Description: Home: journal news rows
 */
?>
<!-- wp:group {"anchor":"journal","className":"hm-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section id="journal" class="wp-block-group alignfull hm-sec"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--caps"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--caps"><?php echo esc_html( hama_marine_t( 'journal_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hm-sub hm-sub--l"} -->
<p class="hm-sub hm-sub--l"><?php echo esc_html( hama_marine_t( 'journal_sub' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-more"} -->
<p class="hm-more"><a href="<?php echo hama_marine_url( '/journal/' ); ?>"><?php echo esc_html( hama_marine_t( 'journal_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hm-list","layout":{"type":"default"}} -->
<div class="wp-block-query hm-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"hm-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-nrow"><!-- wp:post-date {"format":"Y.m.d","className":"hm-nrow__date"} /-->

<!-- wp:post-terms {"term":"category","className":"hm-nrow__cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"hm-nrow__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
