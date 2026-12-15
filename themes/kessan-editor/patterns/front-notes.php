<?php
/**
 * Title: Home: notes and print calendar (dome tabs)
 * Slug: kessan-editor/front-notes
 * Categories: kessan-editor
 * Inserter: no
 * Viewport Width: 1440
 * Description: Two half-disc tabs, Notes active and Print calendar, fused to a white sheet of six dated note rows with line icons.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ke-sec ke-sec--grain ke-sec--tabs","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ke-sec ke-sec--grain ke-sec--tabs"><!-- wp:group {"className":"ke-in","layout":{"type":"default"}} -->
<div class="wp-block-group ke-in"><!-- wp:html -->
<div class="ke-domes"><a class="ke-dome is-active" href="/notes/"><svg class="ke-lineicon" viewBox="0 0 32 32" width="32" height="32" aria-hidden="true" focusable="false"><g fill="none" stroke="#14808F" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M6 26l1.5-6L22 5l4 4L11.5 24z M19 8l4 4"/></g></svg><span><?php echo esc_html( kessan_editor_t( "notes_tab1" ) ); ?></span></a><a class="ke-dome" href="/booking/#calendar"><svg class="ke-lineicon" viewBox="0 0 32 32" width="32" height="32" aria-hidden="true" focusable="false"><g fill="none" stroke="#14808F" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M5 8h22v19H5z M5 14h22 M11 4v6M21 4v6"/></g></svg><span><?php echo esc_html( kessan_editor_t( "notes_tab2" ) ); ?></span></a></div>
<!-- /wp:html --><!-- wp:group {"className":"ke-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group ke-sheet"><!-- wp:group {"className":"ke-nrows sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrows sp-stagger"><!-- wp:group {"className":"ke-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow sp-reveal sp-reveal--up"><!-- wp:group {"className":"ke-nrow__ic","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__ic"><!-- wp:html -->
<svg class="ke-lineicon" viewBox="0 0 32 32" width="40" height="40" aria-hidden="true" focusable="false"><g fill="none" stroke="#14808F" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M6 26l1.5-6L22 5l4 4L11.5 24z M19 8l4 4"/></g></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__tx"><!-- wp:paragraph {"className":"ke-nrow__d"} -->
<p class="ke-nrow__d"><?php echo esc_html( kessan_editor_t( 'n1_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-nrow__t"} -->
<h3 class="wp-block-heading ke-nrow__t"><?php echo esc_html( kessan_editor_t( 'n1_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-dash ke-dash--amber"} -->
<p class="ke-dash ke-dash--amber"><?php echo esc_html( kessan_editor_t( 'n1_g' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow sp-reveal sp-reveal--up"><!-- wp:group {"className":"ke-nrow__ic","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__ic"><!-- wp:html -->
<svg class="ke-lineicon" viewBox="0 0 32 32" width="40" height="40" aria-hidden="true" focusable="false"><g fill="none" stroke="#14808F" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M4 20L20 4l8 8L12 28z M10 18l3 3M14 14l3 3M18 10l3 3"/></g></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__tx"><!-- wp:paragraph {"className":"ke-nrow__d"} -->
<p class="ke-nrow__d"><?php echo esc_html( kessan_editor_t( 'n2_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-nrow__t"} -->
<h3 class="wp-block-heading ke-nrow__t"><?php echo esc_html( kessan_editor_t( 'n2_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-dash ke-dash--amber"} -->
<p class="ke-dash ke-dash--amber"><?php echo esc_html( kessan_editor_t( 'n2_g' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow sp-reveal sp-reveal--up"><!-- wp:group {"className":"ke-nrow__ic","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__ic"><!-- wp:html -->
<svg class="ke-lineicon" viewBox="0 0 32 32" width="40" height="40" aria-hidden="true" focusable="false"><g fill="none" stroke="#14808F" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M7 5h14l5 5v17H7z M21 5v5h5 M11 15h11M11 20h11"/></g></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__tx"><!-- wp:paragraph {"className":"ke-nrow__d"} -->
<p class="ke-nrow__d"><?php echo esc_html( kessan_editor_t( 'n3_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-nrow__t"} -->
<h3 class="wp-block-heading ke-nrow__t"><?php echo esc_html( kessan_editor_t( 'n3_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-dash ke-dash--amber"} -->
<p class="ke-dash ke-dash--amber"><?php echo esc_html( kessan_editor_t( 'n3_g' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow sp-reveal sp-reveal--up"><!-- wp:group {"className":"ke-nrow__ic","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__ic"><!-- wp:html -->
<svg class="ke-lineicon" viewBox="0 0 32 32" width="40" height="40" aria-hidden="true" focusable="false"><g fill="none" stroke="#14808F" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M5 8h22v19H5z M5 14h22 M11 4v6M21 4v6"/></g></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__tx"><!-- wp:paragraph {"className":"ke-nrow__d"} -->
<p class="ke-nrow__d"><?php echo esc_html( kessan_editor_t( 'n4_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-nrow__t"} -->
<h3 class="wp-block-heading ke-nrow__t"><?php echo esc_html( kessan_editor_t( 'n4_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-dash ke-dash--amber"} -->
<p class="ke-dash ke-dash--amber"><?php echo esc_html( kessan_editor_t( 'n4_g' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow sp-reveal sp-reveal--up"><!-- wp:group {"className":"ke-nrow__ic","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__ic"><!-- wp:html -->
<svg class="ke-lineicon" viewBox="0 0 32 32" width="40" height="40" aria-hidden="true" focusable="false"><g fill="none" stroke="#14808F" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M6 26l1.5-6L22 5l4 4L11.5 24z M19 8l4 4"/></g></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__tx"><!-- wp:paragraph {"className":"ke-nrow__d"} -->
<p class="ke-nrow__d"><?php echo esc_html( kessan_editor_t( 'n5_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-nrow__t"} -->
<h3 class="wp-block-heading ke-nrow__t"><?php echo esc_html( kessan_editor_t( 'n5_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-dash ke-dash--amber"} -->
<p class="ke-dash ke-dash--amber"><?php echo esc_html( kessan_editor_t( 'n5_g' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow sp-reveal sp-reveal--up"><!-- wp:group {"className":"ke-nrow__ic","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__ic"><!-- wp:html -->
<svg class="ke-lineicon" viewBox="0 0 32 32" width="40" height="40" aria-hidden="true" focusable="false"><g fill="none" stroke="#14808F" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M7 5h14l5 5v17H7z M21 5v5h5 M11 15h11M11 20h11"/></g></svg>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ke-nrow__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ke-nrow__tx"><!-- wp:paragraph {"className":"ke-nrow__d"} -->
<p class="ke-nrow__d"><?php echo esc_html( kessan_editor_t( 'n6_d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ke-nrow__t"} -->
<h3 class="wp-block-heading ke-nrow__t"><?php echo esc_html( kessan_editor_t( 'n6_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ke-dash ke-dash--amber"} -->
<p class="ke-dash ke-dash--amber"><?php echo esc_html( kessan_editor_t( 'n6_g' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"ke-btns ke-btns--c"} -->
<div class="wp-block-buttons ke-btns ke-btns--c"><!-- wp:button {"className":"ke-pill"} -->
<div class="wp-block-button ke-pill"><a class="wp-block-button__link wp-element-button" href="/notes/"><?php echo esc_html( kessan_editor_t( 'notes_cta' ) ); ?><span class="ke-pill__disc"><svg class="ke-chev" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2"/></svg></span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
