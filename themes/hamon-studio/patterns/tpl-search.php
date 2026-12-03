<?php
/**
 * Title: Search results
 * Slug: hamon-studio/tpl-search
 * Categories: hamon-studio
 * Keywords: portrait, photography, studio
 * Viewport Width: 1440
 * Inserter: no
 * Description: Search title and results.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-pagehead"><!-- wp:group {"className":"hm-wrap hm-wrap--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--narrow"><!-- wp:paragraph {"className":"hm-eyebrow hm-eyebrow--dark"} -->
<p class="hm-eyebrow hm-eyebrow--dark"><?php echo esc_html( hamon_studio_t( 'srch_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"search","className":"hm-pagetitle"} /-->

<!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","className":"hm-search"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"hm-sec hm-notessec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hm-sec hm-notessec"><!-- wp:group {"className":"hm-wrap hm-wrap--col","layout":{"type":"default"}} -->
<div class="wp-block-group hm-wrap hm-wrap--col"><!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"hm-notes"} -->
<div class="wp-block-query hm-notes"><!-- wp:post-template -->
<!-- wp:group {"className":"hm-note","layout":{"type":"default"}} -->
<div class="wp-block-group hm-note"><!-- wp:post-date {"className":"hm-note__date"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"hm-note__title"} /-->

<!-- wp:post-excerpt {"className":"hm-note__cat"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
