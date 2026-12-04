<?php
/**
 * Title: Template: single post
 * Slug: jikai-audio/tpl-single
 * Categories: jikai-audio
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Post title, meta, a 16:9 rounded featured image and a narrow text column.
 */
?>
<!-- wp:group {"tagName":"main","className":"ja-main","layout":{"type":"default"}} -->
<main class="wp-block-group ja-main"><!-- wp:group {"className":"ja-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-phead"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:post-title {"level":1,"className":"ja-h1 ja-h1--page"} /-->

<!-- wp:post-date {"className":"ja-date"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ja-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:post-featured-image {"aspectRatio":"16/9","className":"ja-post__img"} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /-->

<!-- wp:post-terms {"term":"post_tag","className":"ja-tags"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ja-sec ja-more","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-more"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-opener","layout":{"type":"default"}} -->
<div class="wp-block-group ja-opener"><!-- wp:heading {"level":2,"className":"ja-opener__l"} -->
<h2 class="wp-block-heading ja-opener__l"><?php echo esc_html( jikai_audio_t( 'op_more' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-opener__r"} -->
<p class="ja-opener__r"><a href="<?php echo jikai_audio_url( '/journal/' ); ?>"><?php echo esc_html( jikai_audio_t( 'op_journal_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
</main>
<!-- /wp:group -->
