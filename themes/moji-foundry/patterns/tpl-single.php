<?php
/**
 * Title: Template: single post
 * Slug: moji-foundry/tpl-single
 * Categories: moji-foundry
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Post title, meta, a 16:9 rounded featured image and a narrow text column.
 */
?>
<!-- wp:group {"tagName":"main","className":"mj-main","layout":{"type":"default"}} -->
<main class="wp-block-group mj-main"><!-- wp:group {"className":"mj-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-phead"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:post-title {"level":1,"className":"mj-h1 mj-h1--page"} /-->

<!-- wp:post-date {"className":"mj-date"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"mj-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-sec"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"mj-post__img"} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:post-terms {"term":"post_tag","className":"mj-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"mj-sec mj-more","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-sec mj-more"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'op_more' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"><a href="<?php echo moji_foundry_url( '/journal/' ); ?>"><?php echo esc_html( moji_foundry_t( 'op_journal_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
</main>
<!-- /wp:group -->
