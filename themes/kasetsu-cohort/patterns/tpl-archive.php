<?php
/**
 * Title: Template: journal listing
 * Slug: kasetsu-cohort/tpl-archive
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Head with chip and a three-up grid of photo-top post cards.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'ph_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display-l","className":"kc-h1d"} -->
<h1 class="wp-block-heading kc-h1d has-display-l-font-size"><?php echo esc_html( kasetsu_cohort_t( 'ph_journal' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-sub"} -->
<p class="kc-sub"><?php echo esc_html( kasetsu_cohort_t( 'journal_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-sec kc-listing","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-listing"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"kc-posts"} -->
<div class="wp-block-query kc-posts"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"kc-pcard","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pcard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1.96/1","className":"kc-pcard__img"} /--><!-- wp:group {"className":"kc-pcard__body","layout":{"type":"default"}} -->
<div class="wp-block-group kc-pcard__body"><!-- wp:post-date {"format":"j M Y","className":"kc-date-s"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"kc-pcard__t"} /-->
<!-- wp:read-more {"content":"<?php echo esc_html( kasetsu_cohort_t( 'read' ) ); ?>","className":"kc-more"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
