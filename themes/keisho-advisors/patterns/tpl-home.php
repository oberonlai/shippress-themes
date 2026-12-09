<?php
/**
 * Title: Template: posts page
 * Slug: keisho-advisors/tpl-home
 * Categories: keisho-advisors
 * Inserter: no
 * Viewport Width: 1440
 * Description: Notes list: page head with a letterbox still and the post cards.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kd-ph","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kd-ph"><!-- wp:group {"className":"kd-in kd-ph__in","layout":{"type":"default"}} -->
<div class="wp-block-group kd-in kd-ph__in"><!-- wp:paragraph {"className":"kd-crumb"} -->
<p class="kd-crumb"><a href="/">Home</a> › <a href="/notes/">Notes</a></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kd-h1 kd-h1--inner"} -->
<h1 class="wp-block-heading kd-h1 kd-h1--inner">Notes</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kd-sub"} -->
<p class="kd-sub">What we have learned at family tables: short notes on handovers, ledgers and the shared year.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-still kd-still--letterbox sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kd-still kd-still--letterbox sp-parallax"><!-- wp:group {"className":"sp-parallax__layer","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax__layer"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kd-still__frame kd-still__frame--1"} -->
<figure class="wp-block-image size-full kd-still__frame kd-still__frame--1"><img src="<?php echo keisho_advisors_img( 'img-10.webp' ); ?>" alt="Warehouse aisle with a founder and a younger manager"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:html -->
<span class="kd-still__feather kd-still__feather--start" aria-hidden="true"></span><span class="kd-still__feather kd-still__feather--end" aria-hidden="true"></span><div class="kd-still__dashes" aria-hidden="true"><span class="kd-dash kd-dash--1"></span><span class="kd-dash kd-dash--2"></span><span class="kd-dash kd-dash--3"></span></div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-flow","layout":{"type":"default"}} -->
<div class="wp-block-group kd-flow"><!-- wp:group {"tagName":"section","align":"full","className":"kd-sec kd-listing","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kd-sec kd-listing"><!-- wp:group {"className":"kd-in","layout":{"type":"default"}} -->
<div class="wp-block-group kd-in"><!-- wp:query {"queryId":2,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"kd-qlist kd-qlist--feat"} -->
<div class="wp-block-query kd-qlist kd-qlist--feat"><!-- wp:post-template -->
<!-- wp:group {"className":"kd-feat","layout":{"type":"default"}} -->
<div class="wp-block-group kd-feat"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"2/1","className":"kd-feat__img"} /-->
<!-- wp:group {"className":"kd-feat__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kd-feat__txt"><!-- wp:paragraph {"className":"kd-eyebrow"} -->
<p class="kd-eyebrow">Featured</p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"isLink":true,"level":2,"className":"kd-feat__t"} /-->
<!-- wp:post-excerpt {"excerptLength":32,"className":"kd-feat__b"} /-->
<!-- wp:post-date {"format":"j F Y","className":"kd-meta"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:query {"queryId":3,"query":{"perPage":9,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"kd-qlist"} -->
<div class="wp-block-query kd-qlist"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"kd-pcard","layout":{"type":"default"}} -->
<div class="wp-block-group kd-pcard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"kd-pcard__img"} /-->
<!-- wp:post-terms {"term":"category","className":"kd-chip"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"kd-pcard__t"} /-->
<!-- wp:post-date {"format":"j F Y","className":"kd-meta"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"className":"kd-dock","layout":{"type":"default"}} -->
<div class="wp-block-group kd-dock"><!-- wp:group {"className":"kd-in kd-dock__in","layout":{"type":"default"}} -->
<div class="wp-block-group kd-in kd-dock__in"><!-- wp:html -->
<a class="kd-dock__up" href="#top" aria-label="<?php echo keisho_advisors_a( 'back_to_top' ); ?>"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" focusable="false"><path d="M3 10l5-5 5 5" stroke="currentColor" stroke-width="1.6"/></svg></a>
<!-- /wp:html -->
<!-- wp:group {"className":"kd-dock__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kd-dock__txt"><!-- wp:paragraph {"className":"kd-dock__t"} -->
<p class="kd-dock__t">Request a briefing</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kd-dock__s"} -->
<p class="kd-dock__s">90 minutes at your table · no fee · reply within 3 working days</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"kd-btns"} -->
<div class="wp-block-buttons kd-btns"><!-- wp:button {"className":"kd-btn kd-btn--arrow"} -->
<div class="wp-block-button kd-btn kd-btn--arrow"><a class="wp-block-button__link wp-element-button" href="/briefing/">Request a briefing</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
