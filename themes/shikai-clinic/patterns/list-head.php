<?php
/**
 * Title: Case Notes: page head
 * Slug: shikai-clinic/list-head
 * Categories: shikai-clinic
 * Keywords: eye clinic, case notes, posts
 * Viewport Width: 1440
 * Inserter: no
 * Description: The posts-page head: eyebrow, large title and how a case note is bounded, with a still-life photograph in a framed window.
 */
?>
<!-- wp:group {"className":"sk-ph sk-ph--noprint","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ph sk-ph--noprint"><!-- wp:group {"className":"sk-ph__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ph__in"><!-- wp:group {"className":"sk-ph__text","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ph__text"><!-- wp:paragraph {"className":"sk-eyebrow"} -->
<p class="sk-eyebrow"><?php echo esc_html( shikai_clinic_t( 'notes_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sk-h1 sk-ph__h1"} -->
<h1 class="wp-block-heading sk-h1 sk-ph__h1"><?php echo esc_html( shikai_clinic_t( 'notes_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-ph__intro"} -->
<p class="sk-ph__intro"><?php echo esc_html( shikai_clinic_t( 'notes_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-ph__more"} -->
<p class="sk-ph__more"><?php echo esc_html( shikai_clinic_t( 'notes_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-ph__mid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ph__mid"><!-- wp:paragraph {"className":"sk-tag"} -->
<p class="sk-tag"><?php echo esc_html( shikai_clinic_t( 'notes_tag' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sk-window","layout":{"type":"default"}} -->
<div class="wp-block-group sk-window"><!-- wp:group {"className":"sk-window__ph","layout":{"type":"default"}} -->
<div class="wp-block-group sk-window__ph"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-win sk-win--1"} -->
<figure class="wp-block-image size-large sk-win sk-win--1"><img src="<?php echo shikai_clinic_img( 'p04-chart-room.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
