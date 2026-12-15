<?php
/**
 * Title: Home: book a print slot
 * Slug: kessan-editor/front-close
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: Editor portrait on a grey mat with a docked tab, the booking call, hours, address and two buttons.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ke-sec ke-sec--white","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ke-sec ke-sec--white"><!-- wp:group {"className":"ke-in ke-split ke-split--close","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in ke-split ke-split--close"><!-- wp:group {"className":"ke-split__fig","layout":{"type":"default"}} -->
<div class="wp-block-group ke-split__fig"><!-- wp:group {"className":"ke-mat ke-mat--lg ke-mat--portrait","layout":{"type":"default"}} -->
<div class="wp-block-group ke-mat ke-mat--lg ke-mat--portrait"><!-- wp:image {"sizeSlug":"full","className":"ke-cover ke-cover--portrait"} -->
<figure class="wp-block-image size-full ke-cover ke-cover--portrait"><img src="<?php echo kessan_editor_img( 'portrait-editor.webp' ); ?>" alt="<?php echo kessan_editor_a( 'alt_portrait' ); ?>" loading="lazy"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ke-tab ke-tab--lg"} -->
<p class="ke-tab ke-tab--lg"><?php echo esc_html( kessan_editor_t( 'close_tab' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-split__txt","layout":{"type":"default"}} -->
<div class="wp-block-group ke-split__txt"><!-- wp:paragraph {"className":"ke-dash"} -->
<p class="ke-dash"><?php echo esc_html( kessan_editor_t( 'close_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ke-h2"} -->
<h2 class="wp-block-heading ke-h2"><?php echo esc_html( kessan_editor_t( 'close_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-prose"} -->
<p class="ke-prose"><?php echo esc_html( kessan_editor_t( 'close_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ke-small"} -->
<p class="ke-small"><?php echo esc_html( kessan_editor_t( 'close_hours' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ke-small"} -->
<p class="ke-small"><?php echo esc_html( kessan_editor_t( 'close_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ke-btns"} -->
<div class="wp-block-buttons ke-btns"><!-- wp:button {"className":"ke-btn ke-btn--ink"} -->
<div class="wp-block-button ke-btn ke-btn--ink"><a class="wp-block-button__link wp-element-button" href="/booking/"><?php echo esc_html( kessan_editor_t( 'close_b1' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"ke-btn ke-btn--outline"} -->
<div class="wp-block-button ke-btn ke-btn--outline"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kessan-editor.example"><?php echo esc_html( kessan_editor_t( 'close_b2' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
