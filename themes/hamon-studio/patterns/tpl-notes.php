<?php
/**
 * Title: Founders' notes
 * Slug: hamon-studio/tpl-notes
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Inserter: no
 * Description: The posts page: a centred title and the notes as rows with a framed thumbnail.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-newshead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-newshead"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow hm-lockup--center","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow hm-lockup--center"><!-- wp:paragraph {"className":"hm-eyebrow hm-eyebrow--dark"} -->
<p class="hm-eyebrow hm-eyebrow--dark"><?php echo esc_html( hamon_studio_t( 'eyebrow_notes' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"hm-pagetitle"} -->
<h1 class="wp-block-heading hm-pagetitle"><?php echo esc_html( hamon_studio_t( 'title_notes' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hm-body hm-news__lead"} -->
<p class="hm-body hm-news__lead"><?php echo esc_html( hamon_studio_t( 'lead_notes' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-notessec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-notessec"><!-- wp:group {"className":"hm-wrap hm-wrap--col","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--col"><!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"hm-notes hm-notes--thumbs"} -->
<div class="wp-block-query hm-notes hm-notes--thumbs"><!-- wp:post-template -->
<!-- wp:group {"className":"hm-note hm-note--thumb","layout":{"type":"default"}} -->
<div class="wp-block-group hm-note hm-note--thumb"><!-- wp:group {"className":"hm-note__frame hm-grain","layout":{"type":"default"}} -->
<div class="wp-block-group hm-note__frame hm-grain"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"hm-note__thumb"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"hm-note__text","layout":{"type":"default"}} -->
<div class="wp-block-group hm-note__text"><!-- wp:post-date {"className":"hm-note__date"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"hm-note__title"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"hm-note__excerpt"} /-->

<!-- wp:post-terms {"term":"category","className":"hm-note__cat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
