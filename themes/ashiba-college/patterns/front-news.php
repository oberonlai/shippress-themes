<?php
/**
 * Title: Home: dated news rows with dark pill chips
 * Slug: ashiba-college/front-news
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: A section head with links on the right and four dated rows from the latest posts, each with a dark pill category chip, ruled in grey.
 */
?>
<!-- wp:group {"className":"ac-sec ac-news","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-news"><!-- wp:group {"className":"ac-in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in"><!-- wp:group {"className":"ac-sechead","layout":{"type":"default"}} -->
<div class="wp-block-group ac-sechead"><!-- wp:group {"className":"ac-sechead__l","layout":{"type":"default"}} -->
<div class="wp-block-group ac-sechead__l"><!-- wp:paragraph {"className":"ac-eyebrow"} -->
<p class="ac-eyebrow"><?php echo esc_html( ashiba_college_t( 'news_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'news_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-sechead__r","layout":{"type":"default"}} -->
<div class="wp-block-group ac-sechead__r"><!-- wp:paragraph {"className":"ac-links"} -->
<p class="ac-links"><a href="<?php echo ashiba_college_url( '/news/' ); ?>"><?php echo esc_html( ashiba_college_t( 'news_all' ) ); ?></a> <a href="<?php echo ashiba_college_url( '/tickets/' ); ?>"><?php echo esc_html( ashiba_college_t( 'news_tickets' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:query {"queryId":1,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"ac-rows","layout":{"type":"default"}} -->
<div class="wp-block-query ac-rows"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"ac-row","layout":{"type":"default"}} -->
<div class="wp-block-group ac-row"><!-- wp:post-date {"format":"Y.m.d","className":"ac-row__date"} /-->

<!-- wp:post-terms {"term":"category","className":"ac-row__chip"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"ac-row__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
