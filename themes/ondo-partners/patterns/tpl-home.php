<?php
/**
 * Title: Template: journal list
 * Slug: ondo-partners/tpl-home
 * Categories: ondo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts page: cover head and the list of dated notes.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"on-cover","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-cover"><!-- wp:group {"className":"on-cover__text","layout":{"type":"default"}} -->
<div class="wp-block-group on-cover__text"><!-- wp:paragraph {"className":"on-label"} -->
<p class="on-label"><?php echo esc_html( ondo_partners_t( 'nav_journal' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"on-h1 on-h1--inner"} -->
<h1 class="wp-block-heading on-h1 on-h1--inner has-xx-large-font-size"><?php echo esc_html( ondo_partners_t( 'nav_journal' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"on-lede"} -->
<p class="on-lede"><?php echo esc_html( ondo_partners_t( 'tpl_journal_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-cover__field sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group on-cover__field sp-parallax"><!-- wp:html -->
<div class="sp-parallax__layer on-ghost on-ghost--cover" aria-hidden="true"><span class="on-ghost__w on-ghost__w--a">NOTES</span><span class="on-ghost__w on-ghost__w--f">THE DESK</span></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"on-sec on-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-sec on-listing"><!-- wp:group {"className":"on-in","layout":{"type":"default"}} -->
<div class="wp-block-group on-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"on-qrows"} -->
<div class="wp-block-query on-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"on-row on-row--note","layout":{"type":"default"}} -->
<div class="wp-block-group on-row on-row--note"><!-- wp:group {"className":"on-row__meta","layout":{"type":"default"}} -->
<div class="wp-block-group on-row__meta"><!-- wp:post-date {"format":"Y.m.d","className":"on-date"} /-->
<!-- wp:post-terms {"term":"category","className":"on-chip"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":2,"className":"on-note__t"} /-->
<!-- wp:post-excerpt {"excerptLength":26,"className":"on-small"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
