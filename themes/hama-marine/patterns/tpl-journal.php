<?php
/**
 * Title: Template: journal
 * Slug: hama-marine/tpl-journal
 * Categories: hama-marine
 * Keywords: chandlery, rope, coatings, hardware
 * Viewport Width: 1440
 * Inserter: no
 * Description: Template: journal
 */
?>
<!-- wp:group {"className":"hm-main","tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group hm-main"><!-- wp:group {"className":"hm-pagehead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-pagehead"><!-- wp:group {"className":"hm-in","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in"><!-- wp:heading {"level":1,"className":"hm-h1 hm-h1--page"} -->
<h1 class="wp-block-heading hm-h1 hm-h1--page"><?php echo esc_html( hama_marine_t( 'journal_pt' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s hm-sec--first","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s hm-sec--first"><!-- wp:group {"className":"hm-in hm-in--wide","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-in--wide"><!-- wp:paragraph {"className":"hm-intro"} -->
<p class="hm-intro"><?php echo esc_html( hama_marine_t( 'journal_intro' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hm-jmosaic","layout":{"type":"default"}} -->
<div class="wp-block-query hm-jmosaic"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"hm-jcard","layout":{"type":"default"}} -->
<div class="wp-block-group hm-jcard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"hm-jcard__img"} /-->

<!-- wp:group {"className":"hm-card__label hm-jcard__label","layout":{"type":"default"}} -->
<div class="wp-block-group hm-card__label hm-jcard__label"><!-- wp:post-terms {"term":"category","className":"hm-jcard__cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"hm-jcard__title"} /-->

<!-- wp:post-date {"format":"Y.m.d","className":"hm-jcard__date"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s hm-sec--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s hm-sec--pale"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'journal_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'journal_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'journal_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s"><!-- wp:group {"className":"hm-in hm-split","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in hm-split"><!-- wp:group {"className":"hm-news-l","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-l"><!-- wp:heading {"level":2,"className":"hm-h2 hm-h2--side"} -->
<h2 class="wp-block-heading hm-h2 hm-h2--side"><?php echo esc_html( hama_marine_t( 'journal_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-news-r","layout":{"type":"default"}} -->
<div class="wp-block-group hm-news-r"><!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'journal_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"hm-lead"} -->
<p class="hm-lead"><?php echo esc_html( hama_marine_t( 'journal_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"hm-sec hm-sec--s","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-sec--s"><!-- wp:group {"className":"hm-in","layout":{"type":"default"}} -->
<div class="wp-block-group hm-in"><!-- wp:query {"query":{"perPage":6,"pages":0,"offset":3,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hm-list","layout":{"type":"default"}} -->
<div class="wp-block-query hm-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"hm-nrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-nrow"><!-- wp:post-date {"format":"Y.m.d","className":"hm-nrow__date"} /-->

<!-- wp:post-terms {"term":"category","className":"hm-nrow__cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"hm-nrow__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
