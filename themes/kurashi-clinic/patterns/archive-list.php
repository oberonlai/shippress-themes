<?php
/**
 * Title: Archive: note rows
 * Slug: kurashi-clinic/archive-list
 * Categories: kurashi-clinic
 * Keywords: clinic, news, notes, list
 * Viewport Width: 1440
 * Inserter: no
 * Description: The notes as hairline rows with date, category chip and title, with pagination.
 */
?>
<!-- wp:group {"className":"kc-newsrows","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-newsrows"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"kc-post","layout":{"type":"default"}} -->
<div class="wp-block-group kc-post"><!-- wp:group {"className":"kc-post__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group kc-post__meta"><!-- wp:post-date {"format":"Y.m.d"} /-->

<!-- wp:post-terms {"term":"category"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"moreText":"","excerptLength":28,"className":"kc-sub"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'news_empty' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
