<?php
/**
 * Title: Template: archive
 * Slug: senryaku-partners/tpl-archive
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Category, tag and date archives: seam head and the card list.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ih","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ih">
<!-- wp:group {"className":"sk-ih__stage","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__stage">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-ih__photo"} -->
<figure class="wp-block-image size-full sk-ih__photo"><img src="<?php echo senryaku_partners_img( 'img-01.webp' ); ?>" alt="<?php echo senryaku_partners_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:html -->
<div class="sk-ih__field" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-ih__ink","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__ink">
<!-- wp:query-title {"type":"archive","level":1,"className":"sk-h1"} /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-ih__light sk-ih__dup","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__light sk-ih__dup">
<!-- wp:query-title {"type":"archive","level":0,"className":"sk-h1 sk-ih__dup"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-listing"><!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sk-qlist"} -->
<div class="wp-block-query sk-qlist"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"sk-pcard","layout":{"type":"default"}} -->
<div class="wp-block-group sk-pcard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"sk-pcard__img"} /-->
<!-- wp:post-terms {"term":"category","className":"sk-chip sk-chip--red"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"className":"sk-pcard__t"} /-->
<!-- wp:post-date {"format":"j M Y","className":"sk-pcard__d"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --><!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-iclose","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-iclose">
<!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in">
<!-- wp:group {"className":"sk-qbar","layout":{"type":"default"}} -->
<div class="wp-block-group sk-qbar">
<!-- wp:html -->
<svg class="sk-qbar__g" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="1" y="1" width="18" height="18"/><path d="M13 1 7 19"/></svg>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"sk-qbar__t"} -->
<p class="sk-qbar__t"><?php echo esc_html( senryaku_partners_t( 'close_bar' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"sk-qbar__btn"} -->
<div class="wp-block-buttons sk-qbar__btn"><!-- wp:button {"className":"sk-btn-bar"} -->
<div class="wp-block-button sk-btn-bar"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( senryaku_partners_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
