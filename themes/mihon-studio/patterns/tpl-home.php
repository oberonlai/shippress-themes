<?php
/**
 * Title: Template: journal
 * Slug: mihon-studio/tpl-home
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Journal listing with the page head.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--head"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:html -->
<div class="mh-strip"><figure><img src="<?php echo mihon_studio_img( 'img-01.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img01' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-05.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img05' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-07.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img07' ); ?>" width="1400" height="1050" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead"><!-- wp:heading {"level":1,"className":"mh-h1 mh-h1--inner","fontSize":"xx-large"} -->
<h1 class="wp-block-heading mh-h1 mh-h1--inner has-xx-large-font-size"><?php echo esc_html( mihon_studio_t( 'tpl_journal_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:group {"className":"mh-pagehead__side","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead__side"><!-- wp:paragraph {"className":"mh-index"} -->
<p class="mh-index">10 / 10</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-crumb"} -->
<p class="mh-crumb"><?php echo esc_html( mihon_studio_t( 'crumb_journal' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-lede","fontSize":"lead"} -->
<p class="mh-lede has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'tpl_journal_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-listing"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"mh-qrows"} -->
<div class="wp-block-query mh-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"mh-note-row","layout":{"type":"default"}} -->
<div class="wp-block-group mh-note-row"><!-- wp:post-date {"format":"Y-m-d","className":"mh-note-row__d"} /--><!-- wp:post-terms {"term":"category","className":"mh-note-row__c"} /--><!-- wp:post-title {"isLink":true,"level":3,"className":"mh-note-row__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
