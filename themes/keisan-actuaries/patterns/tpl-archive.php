<?php
/**
 * Title: Archive: head and list
 * Slug: keisan-actuaries/tpl-archive
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, notes
 * Viewport Width: 1440
 * Inserter: no
 * Description: Archive title with the term description, then dated rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kz-phead kz-phead--inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kz-phead kz-phead--inner"><!-- wp:group {"className":"kz-phead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group kz-phead__panel"><!-- wp:paragraph {"className":"kz-phead__label"} -->
<p class="kz-phead__label"><?php echo esc_html( keisan_actuaries_t( 'archive' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"kz-h1 kz-h1--page kz-phead__h"} /--></div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-phead__img sp-parallax"} -->
<figure class="wp-block-image size-full kz-phead__img sp-parallax"><img src="<?php echo keisan_actuaries_img( 'window-bench.webp' ); ?>" alt=""/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->


<!-- wp:pattern {"slug":"keisan-actuaries/tpl-archive-list"} /-->
