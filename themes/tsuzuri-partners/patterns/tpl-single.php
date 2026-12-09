<?php
/**
 * Title: Template: single note
 * Slug: tsuzuri-partners/tpl-single
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: One note on a ruled memo head, then the text.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tp-ph tp-ph--solo tp-ph--plain","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tp-ph tp-ph--solo tp-ph--plain"><!-- wp:group {"className":"tp-in tp-phead tp-ph__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-phead tp-ph__grid"><!-- wp:group {"className":"tp-ph__l","layout":{"type":"default"}} -->
<div class="wp-block-group tp-ph__l"><!-- wp:group {"className":"tp-memo tp-phead__memo","layout":{"type":"default"}} -->
<div class="wp-block-group tp-memo tp-phead__memo"><!-- wp:paragraph {"className":"tp-eyebrow"} -->
<p class="tp-eyebrow"><?php echo esc_html( tp_t( 'nav_notes' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:post-title {"level":1,"fontSize":"xx-large","className":"tp-h1"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"article","className":"tp-in tp-in--760 tp-single","layout":{"type":"default"}} -->
<article class="wp-block-group tp-in tp-in--760 tp-single"><!-- wp:post-date {"format":"Y/m/d"} /--><!-- wp:post-featured-image {"aspectRatio":"3/2"} /--><!-- wp:post-content {"layout":{"type":"default"}} /--><!-- wp:post-terms {"term":"post_tag"} /--></article>
<!-- /wp:group -->
