<?php
/**
 * Title: Home: notes, three latest posts as ruled text rows
 * Slug: arata-residences/front-notes
 * Categories: arata-residences
 * Keywords: hotel, notices, news, posts
 * Viewport Width: 1440
 * Description: On cool pale, a heading and the three latest posts as text-only rows with date, title and excerpt between 1px rules.
 */
?>
<!-- wp:group {"className":"ar-notes","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-notes"><!-- wp:group {"className":"ar-in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in"><!-- wp:group {"className":"ar-stories__head","layout":{"type":"default"}} -->
<div class="wp-block-group ar-stories__head"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'notes_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-textlink"} -->
<p class="ar-textlink"><a href="<?php echo arata_residences_url( '/news/' ); ?>"><?php echo esc_html( arata_residences_t( 'notes_all' ) ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"ar-list","layout":{"type":"default"}} -->
<div class="wp-block-query ar-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"ar-listrow","layout":{"type":"default"}} -->
<div class="wp-block-group ar-listrow"><!-- wp:post-date {"className":"ar-date"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"ar-h3 ar-listrow__t"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"className":"ar-card__copy ar-listrow__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( arata_residences_t( 'notes_empty' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
