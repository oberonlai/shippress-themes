<?php
/**
 * Title: Home: the problem
 * Slug: kessan-editor/front-problem
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: Narrative block: the ninety-page draft the week before print, with the draft photo on a cover mat and a docked tab.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ke-sec ke-sec--white","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ke-sec ke-sec--white"><!-- wp:group {"className":"ke-in ke-split","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in ke-split"><!-- wp:group {"className":"ke-split__txt","layout":{"type":"default"}} -->
<div class="wp-block-group ke-split__txt"><!-- wp:paragraph {"className":"ke-dash"} -->
<p class="ke-dash"><?php echo esc_html( kessan_editor_t( 'prob_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ke-h2"} -->
<h2 class="wp-block-heading ke-h2"><?php echo esc_html( kessan_editor_t( 'prob_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-prose"} -->
<p class="ke-prose"><?php echo esc_html( kessan_editor_t( 'prob_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ke-prose"} -->
<p class="ke-prose"><?php echo esc_html( kessan_editor_t( 'prob_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ke-prose"} -->
<p class="ke-prose"><?php echo esc_html( kessan_editor_t( 'prob_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-split__fig","layout":{"type":"default"}} -->
<div class="wp-block-group ke-split__fig"><!-- wp:group {"className":"ke-mat ke-mat--lg","layout":{"type":"default"}} -->
<div class="wp-block-group ke-mat ke-mat--lg"><!-- wp:image {"sizeSlug":"full","className":"ke-cover ke-cover--wide"} -->
<figure class="wp-block-image size-full ke-cover ke-cover--wide"><img src="<?php echo kessan_editor_img( 'problem-draft.webp' ); ?>" alt="<?php echo kessan_editor_a( 'alt_draft' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ke-tab ke-tab--lg"} -->
<p class="ke-tab ke-tab--lg"><?php echo esc_html( kessan_editor_t( 'prob_tab' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
