<?php
/**
 * Title: Template: journal index
 * Slug: kikaku-office/tpl-index
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Inserter: no
 * Description: Emerald head with the title and a list of note rows.
 */
?>
<!-- wp:group {"className":"kk-head kk-head--ph kk-head--news","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-head kk-head--ph kk-head--news"><!-- wp:group {"className":"kk-head__win kk-head__win--ph","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__win kk-head__win--ph"><!-- wp:group {"className":"sp-parallax kk-par-6","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax kk-par-6"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kikaku_office_img( 'n3-evening.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_n3' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-head__field","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__field"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kikaku_office_t( 'th_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--in"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--in"><?php echo esc_html( kikaku_office_t( 'tpl_idx_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-lead kk-lead--in"} -->
<p class="kk-lead kk-lead--in"><?php echo esc_html( kikaku_office_t( 'tpl_idx_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:query {"queryId":11,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"kk-query"} -->
<div class="wp-block-query kk-query"><!-- wp:post-template -->
<!-- wp:group {"className":"kk-qrow","layout":{"type":"default"}} -->
<div class="wp-block-group kk-qrow"><!-- wp:group {"className":"kk-qrow__meta","layout":{"type":"default"}} -->
<div class="wp-block-group kk-qrow__meta"><!-- wp:post-date {"className":"kk-qrow__d"} /--><!-- wp:post-terms {"term":"category","className":"kk-qrow__c"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":3,"className":"kk-qrow__t"} /-->
<!-- wp:post-excerpt {"excerptLength":28,"className":"kk-qrow__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --><!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
