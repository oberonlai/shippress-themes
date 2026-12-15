<?php
/**
 * Title: Template: single post
 * Slug: seiyaku-academy/tpl-single
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Single post: title, date, featured image and content.
 */
?>
<!-- wp:group {"className":"sy-sec sy-sec--white sy-single","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white sy-single"><!-- wp:group {"className":"sy-wrap sy-prose","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap sy-prose"><!-- wp:post-terms {"term":"category","className":"sy-chip sy-chip--a"} /-->
<!-- wp:post-title {"level":1,"className":"sy-h1 sy-h1--post"} /-->
<!-- wp:post-date {"format":"j F Y","className":"sy-small"} /-->
<!-- wp:post-featured-image {"className":"sy-photo sy-photo--169"} /-->
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:buttons {"className":"sy-btns sy-btns--after"} -->
<div class="wp-block-buttons sy-btns sy-btns--after"><!-- wp:button {"className":"sy-pill"} -->
<div class="wp-block-button sy-pill"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( seiyaku_academy_t( 'k9639e32c' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"sy-pill"} -->
<div class="wp-block-button sy-pill"><a class="wp-block-button__link wp-element-button" href="/playbook-sample/"><?php echo esc_html( seiyaku_academy_t( 'k26a845f6' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
