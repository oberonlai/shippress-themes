<?php
/**
 * Title: Home: briefing notes (latest three posts as framed sheets)
 * Slug: hyoban-partners/front-notes
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three latest notes, each in a framed sheet with a square thumbnail on the left.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hp-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-sec"><!-- wp:group {"className":"hp-in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in"><!-- wp:group {"className":"hp-strip","layout":{"type":"default"}} -->
<div class="wp-block-group hp-strip"><!-- wp:paragraph {"className":"hp-eyebrow"} -->
<p class="hp-eyebrow"><?php echo esc_html( hyoban_partners_t( 'notes_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"className":"hp-h2"} -->
<h2 class="wp-block-heading hp-h2"><?php echo esc_html( hyoban_partners_t( 'notes_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-notes sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hp-notes sp-reveal sp-reveal--up"><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"hp-q"} -->
<div class="wp-block-query hp-q"><!-- wp:post-template -->
<!-- wp:group {"className":"hp-sheet hp-note","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet hp-note"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","className":"hp-note__img"} /-->
<!-- wp:group {"className":"hp-note__txt","layout":{"type":"default"}} -->
<div class="wp-block-group hp-note__txt"><!-- wp:post-date {"format":"j M Y","className":"hp-note__date"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"hp-note__title"} /-->
<!-- wp:post-excerpt {"excerptLength":22,"className":"hp-note__x"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"hp-textlink hp-textlink--ink hp-notes__all"} -->
<p class="hp-textlink hp-textlink--ink hp-notes__all"><a href="/notes/"><?php echo esc_html( hyoban_partners_t( 'notes_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
