<?php
/**
 * Title: Template: archive, category, tag and search
 * Slug: hyoban-partners/tpl-archive
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Briefing notes list as framed sheets.
 */
?>
<!-- wp:group {"className":"hp-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-phead"><!-- wp:group {"className":"hp-in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in"><!-- wp:group {"className":"hp-strip","layout":{"type":"default"}} -->
<div class="wp-block-group hp-strip"><!-- wp:paragraph {"className":"hp-eyebrow"} -->
<p class="hp-eyebrow"><?php echo esc_html( hyoban_partners_t( 'archive_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"hp-h2"} -->
<h1 class="wp-block-heading hp-h2"><?php echo esc_html( hyoban_partners_t( 'archive_k' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"hp-lead"} -->
<p class="hp-lead"><?php echo esc_html( hyoban_partners_t( 'journal_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"hp-sec hp-sec--pad","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-sec hp-sec--pad"><!-- wp:group {"className":"hp-in hp-notes","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in hp-notes"><!-- wp:query {"queryId":3,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"hp-q"} -->
<div class="wp-block-query hp-q"><!-- wp:post-template -->
<!-- wp:group {"className":"hp-sheet hp-note","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet hp-note"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","className":"hp-note__img"} /-->
<!-- wp:group {"className":"hp-note__txt","layout":{"type":"default"}} -->
<div class="wp-block-group hp-note__txt"><!-- wp:post-date {"format":"j M Y","className":"hp-note__date"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"hp-note__title"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"hp-note__x"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --><!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
