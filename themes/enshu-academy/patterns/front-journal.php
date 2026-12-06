<?php
/**
 * Title: Home: journal
 * Slug: enshu-academy/front-journal
 * Categories: enshu-academy
 * Keywords: incident response, tabletop, fintech, course
 * Viewport Width: 1440
 * Description: Four dated rows from the latest posts, without thumbnails.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"journal","className":"ea-sec ea-journal","layout":{"type":"default"}} -->
<section id="journal" class="wp-block-group alignfull ea-sec ea-journal"><!-- wp:group {"className":"ea-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ea-wrap"><!-- wp:group {"className":"sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up"><!-- wp:group {"className":"ea-head","layout":{"type":"default"}} -->
<div class="wp-block-group ea-head"><!-- wp:paragraph {"className":"ea-num"} -->
<p class="ea-num"><?php echo esc_html( enshu_academy_t( 'num_06' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"className":"ea-word"} -->
<h2 class="wp-block-heading ea-word"><?php echo esc_html( enshu_academy_t( 'jn_word' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ea-sub"} -->
<p class="ea-sub"><?php echo esc_html( enshu_academy_t( 'jn_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":11,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"ea-jlist"} -->
<div class="wp-block-query ea-jlist"><!-- wp:post-template -->
<!-- wp:group {"className":"ea-jrow","layout":{"type":"default"}} -->
<div class="wp-block-group ea-jrow"><!-- wp:post-date {"format":"Y.m.d","className":"ea-jrow__date"} /-->

<!-- wp:post-terms {"term":"category","className":"ea-jrow__cat"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"ea-jrow__title"} /-->

<!-- wp:paragraph {"className":"ea-jrow__go"} -->
<p class="ea-jrow__go">↗</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"ea-link"} -->
<p class="ea-link"><a href="<?php echo enshu_academy_url( '/journal/' ); ?>"><?php echo esc_html( enshu_academy_t( 'jn_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
