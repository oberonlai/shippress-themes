<?php
/**
 * Title: Template: tpl-404
 * Slug: kikitori-cohort/tpl-404
 * Categories: kikitori-cohort
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Not found page with one way back.
 */
?>
<!-- wp:group {"tagName":"main","className":"kc-main","layout":{"type":"default"}} -->
<main class="wp-block-group kc-main"><!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-wide"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'news_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1 kc-h1--page"} -->
<h1 class="wp-block-heading kc-h1 kc-h1--page"><?php echo esc_html( kikitori_cohort_t( 'page_404_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kikitori_cohort_t( 'page_404_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kc-btns"} -->
<div class="wp-block-buttons kc-btns"><!-- wp:button {"className":"kc-pill"} -->
<div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo kikitori_cohort_url( '/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'page_404_a' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
</main>
<!-- /wp:group -->
