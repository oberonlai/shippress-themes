<?php
/**
 * Title: Template: journal list
 * Slug: shokan-studio/tpl-home
 * Categories: shokan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Posts list used by the posts page, archive, category and tag templates.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-head sk-head--journal","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-head sk-head--journal">
<!-- wp:group {"className":"sk-head__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__panel">
<!-- wp:html -->
<div class="sk-stripe sk-stripe--tl" aria-hidden="true"></div>
<div class="sk-stripe sk-stripe--br" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-head__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__grid">
<!-- wp:group {"className":"sk-head__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__text">
<!-- wp:paragraph {"className":"sk-head__eyebrow"} -->
<p class="sk-head__eyebrow"><?php echo esc_html( shokan_studio_t( 'hd_journal_e' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"sk-head__h1","level":1} -->
<h1 class="wp-block-heading sk-head__h1"><?php echo esc_html( shokan_studio_t( 'hd_journal_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-head__lead"} -->
<p class="sk-head__lead"><?php echo esc_html( shokan_studio_t( 'hd_journal_l' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-head__media","layout":{"type":"default"}} -->
<div class="wp-block-group sk-head__media">
<!-- wp:paragraph {"className":"sk-head__num"} -->
<p class="sk-head__num">1</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-head__nl"} -->
<p class="sk-head__nl"><?php echo esc_html( shokan_studio_t( 'hd_journal_nl' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-circle sk-circle--h sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-circle sk-circle--h sp-parallax">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo shokan_studio_img( 'studio-wall.webp' ); ?>" alt="<?php echo shokan_studio_a( 'alt_r1' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"sk-stamp sk-stamp--h"} -->
<p class="sk-stamp sk-stamp--h"><em><?php echo esc_html( shokan_studio_t( 'hd_journal_sd' ) ); ?></em><strong><mark><?php echo esc_html( shokan_studio_t( 'hd_journal_sm' ) ); ?></mark></strong></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"sk-listing","layout":{"type":"default"}} -->
<section class="wp-block-group sk-listing">
<!-- wp:group {"className":"sk-wrap sk-wrap--c","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap sk-wrap--c">
<!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"sk-posts","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"sk-post","layout":{"type":"default"}} -->
<div class="wp-block-group sk-post">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1.41","className":"sk-card__img"} /-->
<!-- wp:post-terms {"term":"category","className":"sk-post__cat"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"sk-card__t"} /-->
<!-- wp:post-date {"format":"j M Y","className":"sk-card__d"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"sk-pager"} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph  -->
<p><?php echo esc_html( shokan_studio_t( 'no_posts' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"sk-sec sk-sec--s sk-sec--band","layout":{"type":"default"}} -->
<section class="wp-block-group sk-sec sk-sec--s sk-sec--band">
<!-- wp:group {"className":"sk-wrap sk-wrap--n","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap sk-wrap--n">
<!-- wp:heading {"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( shokan_studio_t( 'jr_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-prose"} -->
<p class="sk-prose"><?php echo esc_html( shokan_studio_t( 'jr_p' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-close","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-close">
<!-- wp:group {"className":"sk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap">
<!-- wp:heading {"className":"sk-h2 sk-h2--c"} -->
<h2 class="wp-block-heading sk-h2 sk-h2--c"><?php echo esc_html( shokan_studio_t( 'close_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:buttons {"className":"sk-pill sk-pill--c"} -->
<div class="wp-block-buttons sk-pill sk-pill--c"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/request/"><?php echo esc_html( shokan_studio_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
