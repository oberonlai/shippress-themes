<?php
/**
 * Title: Template: single post
 * Slug: mondou-academy/tpl-single
 * Categories: mondou-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Violet field head with the post title and date, then the article.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mo-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-pagehead"><!-- wp:group {"className":"mo-in mo-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-pagehead__in"><!-- wp:post-date {"format":"j M Y","className":"mo-eyebrow"} /-->
<!-- wp:post-title {"level":1,"fontSize":"x-large","className":"mo-btitle mo-btitle--page"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mo-sec mo-sec--light mo-article","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mo-sec mo-sec--light mo-article"><!-- wp:group {"className":"mo-in mo-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group mo-in mo-in--760"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"mo-article__img"} /--><!-- wp:post-content {"layout":{"type":"default"}} /--><!-- wp:paragraph {"className":"mo-caps mo-article__back"} -->
<p class="mo-caps mo-article__back"><a href="/news/"><?php echo esc_html( mondou_academy_t( 'single_back' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
