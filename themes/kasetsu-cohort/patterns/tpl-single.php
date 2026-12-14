<?php
/**
 * Title: Template: single post
 * Slug: kasetsu-cohort/tpl-single
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Post head with date and title, featured image and the content.
 */
?>
<!-- wp:group {"className":"kc-sec kc-single","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-single"><!-- wp:group {"className":"kc-in kc-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-in--760"><!-- wp:post-date {"format":"j F Y","className":"kc-date-s"} /-->
<!-- wp:post-title {"level":1,"className":"kc-h1d kc-h1d--s"} /-->
<!-- wp:post-featured-image {"aspectRatio":"2.2/1","className":"kc-frame"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"category","className":"kc-chip"} /-->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/journal/"><?php echo esc_html( kasetsu_cohort_t( 'post_back' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
