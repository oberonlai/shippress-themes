<?php
/**
 * Title: Template: journal
 * Slug: mihari-photograph/tpl-journal
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts page: the journal title, an Index toggle for categories and tags, the dated list of case stories and field notes and notes on how it is filed.
 */
?>
<!-- wp:group {"tagName":"section","className":"mp-sec mp-inner","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mp-sec mp-inner"><!-- wp:group {"className":"mp-in","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in"><!-- wp:heading {"level":1,"className":"mp-h1 mp-h1--page"} -->
<h1 class="wp-block-heading mp-h1 mp-h1--page"><?php echo esc_html( mihari_photograph_t( 'tpl_archive_t' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-line mp-line--head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-line mp-line--head"><!-- wp:paragraph {"className":"mp-line__label"} -->
<p class="mp-line__label"><?php echo esc_html( mihari_photograph_t( 'jr_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mp-rule mp-rule--head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-rule mp-rule--head"><!-- wp:details {"className":"mp-index"} -->
<details class="wp-block-details mp-index"><summary><?php echo esc_html( mihari_photograph_t( 'idx' ) ); ?></summary><!-- wp:paragraph {"className":"mp-index__list"} -->
<p class="mp-index__list"><a href="/category/case-stories/"><?php echo esc_html( mihari_photograph_t( 'foot_cat1' ) ); ?></a> · <a href="/category/field-notes/"><?php echo esc_html( mihari_photograph_t( 'foot_cat2' ) ); ?></a> · <a href="/tag/concrete/">concrete</a> · <a href="/tag/timber/">timber</a> · <a href="/tag/brick/">brick</a></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-intro","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-intro"><!-- wp:paragraph {"className":"mp-lead"} -->
<p class="mp-lead"><?php echo esc_html( mihari_photograph_t( 'jr_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in"><!-- wp:query {"queryId":2,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"mp-loop"} -->
<div class="wp-block-query mp-loop"><!-- wp:post-template {"className":"mp-loop__list"} -->
<!-- wp:group {"className":"mp-loop__item","layout":{"type":"default"}} -->
<div class="wp-block-group mp-loop__item"><!-- wp:group {"className":"mp-loop__meta","layout":{"type":"flex"}} -->
<div class="wp-block-group mp-loop__meta"><!-- wp:post-date {"className":"mp-loop__date"} /--><!-- wp:post-terms {"term":"category","className":"mp-loop__cat"} /--></div>
<!-- /wp:group --><!-- wp:post-title {"level":2,"isLink":true,"className":"mp-loop__t"} /--><!-- wp:post-excerpt {"className":"mp-loop__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"mp-pager"} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"mp-note"} -->
<p class="mp-note"><?php echo esc_html( mihari_photograph_t( 'tpl_no_results' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-split mp-split--sec ","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--sec "><!-- wp:group {"className":"mp-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__head"><!-- wp:paragraph {"className":"mp-label"} -->
<p class="mp-label">01</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mp-h2 mp-h2--sec"} -->
<h2 class="wp-block-heading mp-h2 mp-h2--sec"><?php echo esc_html( mihari_photograph_t( 'journal_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-split__body sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__body sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'journal_s1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-split mp-split--sec ","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--sec "><!-- wp:group {"className":"mp-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__head"><!-- wp:paragraph {"className":"mp-label"} -->
<p class="mp-label">02</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mp-h2 mp-h2--sec"} -->
<h2 class="wp-block-heading mp-h2 mp-h2--sec"><?php echo esc_html( mihari_photograph_t( 'journal_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-split__body sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__body sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'journal_s2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-split mp-split--sec ","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--sec "><!-- wp:group {"className":"mp-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__head"><!-- wp:paragraph {"className":"mp-label"} -->
<p class="mp-label">03</p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mp-h2 mp-h2--sec"} -->
<h2 class="wp-block-heading mp-h2 mp-h2--sec"><?php echo esc_html( mihari_photograph_t( 'journal_s3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-split__body sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__body sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'journal_s3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
