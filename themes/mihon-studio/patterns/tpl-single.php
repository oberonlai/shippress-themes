<?php
/**
 * Title: Template: post
 * Slug: mihon-studio/tpl-single
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post with the page head and content.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--head"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:html -->
<div class="mh-strip"><figure><img src="<?php echo mihon_studio_img( 'img-03.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img03' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-12.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img12' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-02.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img02' ); ?>" width="1400" height="1050" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-pagehead mh-pagehead--post","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead mh-pagehead--post"><!-- wp:post-title {"level":1,"className":"mh-h1 mh-h1--inner mh-h1--post","fontSize":"xx-large"} /--><!-- wp:group {"className":"mh-pagehead__side","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead__side"><!-- wp:post-terms {"term":"category","className":"mh-index"} /--><!-- wp:post-date {"format":"Y-m-d","className":"mh-crumb"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--post","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--post"><!-- wp:group {"className":"mh-in mh-in--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in mh-in--narrow"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"mh-post-img"} /-->
<!-- wp:post-content {"layout":{"type":"constrained"}} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
