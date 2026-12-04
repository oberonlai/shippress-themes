<?php
/**
 * Title: Template: journal index
 * Slug: koeage-academy/tpl-home
 * Categories: koeage-academy
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Photo head with the journal title, post rows with excerpts and two short notes on the Practice and Studio categories.
 */
?>
<!-- wp:group {"tagName":"main","className":"ka-main","layout":{"type":"default"}} -->
<main class="wp-block-group ka-main"><!-- wp:group {"tagName":"section","align":"full","className":"ka-phead ka-phead--photo","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-phead ka-phead--photo"><!-- wp:group {"className":"ka-cut ka-cut--head","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cut ka-cut--head"><!-- wp:group {"className":"sp-parallax ka-cut__layer","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax ka-cut__layer"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo koeage_academy_img( 'g2.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_g2' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-phead__in"><!-- wp:group {"className":"ka-phead__copy","layout":{"type":"default"}} -->
<div class="wp-block-group ka-phead__copy"><!-- wp:paragraph {"className":"ka-tab"} -->
<p class="ka-tab"><?php echo esc_html( koeage_academy_t( 'tab_journal' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"ka-h1"} -->
<h1 class="wp-block-heading ka-h1"><?php echo esc_html( koeage_academy_t( 'pg_journal_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ka-lead"} -->
<p class="ka-lead"><?php echo esc_html( koeage_academy_t( 'pg_journal_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-archive","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-archive"><!-- wp:group {"className":"ka-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ka-jlist","layout":{"type":"default"}} -->
<div class="wp-block-query ka-jlist"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:post-date {"className":"ka-jdate"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"ka-jtitle"} /-->

<!-- wp:post-excerpt {"excerptLength":28,"className":"ka-jex"} /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-sec--band","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec ka-sec--band"><!-- wp:group {"className":"ka-wrap ka-split ka-split--even","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-split ka-split--even"><!-- wp:group {"className":"ka-split__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ka-split__tx"><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left ka-h2--sm"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left ka-h2--sm"><?php echo esc_html( koeage_academy_t( 'journal_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'journal_s1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-split__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ka-split__tx"><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left ka-h2--sm"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left ka-h2--sm"><?php echo esc_html( koeage_academy_t( 'journal_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'journal_s2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
