<?php
/**
 * Title: Template: search
 * Slug: sakiyomi-partners/tpl-search
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Inserter: no
 * Description: Split head with the search title and field, then result rows.
 */
?>
<!-- wp:group {"className":"sk-head","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-head"><!-- wp:group {"className":"sk-head__media","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__media"><!-- wp:group {"className":"sk-frame sk-frame--window","layout":{"type":"default"}} -->
<div class="wp-block-group sk-frame sk-frame--window"><!-- wp:group {"className":"sk-head__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo sakiyomi_partners_img( 'wall-corner.webp' ); ?>" alt="<?php echo sakiyomi_partners_a( 'alt_head' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-head__copy","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__copy"><!-- wp:html -->
<div class="sk-bar" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:query-title {"type":"search","level":1,"className":"sk-h1 sk-h1--in"} /-->
<!-- wp:paragraph {"className":"sk-lede sk-lede--in"} -->
<p class="sk-lede sk-lede--in"><?php echo esc_html( sakiyomi_partners_t( 'tpl_search_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","className":"sk-search"} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:query {"queryId":13,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sk-query"} -->
<div class="wp-block-query sk-query"><!-- wp:post-template -->
<!-- wp:group {"className":"sk-qrow","layout":{"type":"default"}} -->
<div class="wp-block-group sk-qrow"><!-- wp:group {"className":"sk-qrow__meta","layout":{"type":"default"}} -->
<div class="wp-block-group sk-qrow__meta"><!-- wp:post-date {"className":"sk-qrow__d"} /--><!-- wp:post-terms {"term":"category","className":"sk-qrow__c"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":3,"className":"sk-qrow__t"} /-->
<!-- wp:post-excerpt {"excerptLength":28,"className":"sk-qrow__x"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"sk-pager"} -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
