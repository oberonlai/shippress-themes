<?php
/**
 * Title: Search results
 * Slug: keisan-actuaries/tpl-search
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, notes
 * Viewport Width: 1440
 * Inserter: no
 * Description: Search head and results.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kz-sec kz-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kz-sec kz-pagehead"><!-- wp:paragraph {"className":"kz-label kz-label--left"} -->
<p class="kz-label kz-label--left"><?php echo esc_html( keisan_actuaries_t( 's_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query-title {"type":"search","className":"kz-h1 kz-h1--page"} /-->

<!-- wp:search {"label":<?php echo wp_json_encode( keisan_actuaries_t( 's_label' ) ); ?>,"showLabel":false,"buttonText":<?php echo wp_json_encode( keisan_actuaries_t( 's_btn' ) ); ?>,"className":"kz-search"} /--></section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"keisan-actuaries/tpl-archive-list"} /-->
