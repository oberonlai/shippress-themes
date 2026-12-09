<?php
/**
 * Title: Home: notes from the drawing table
 * Slug: zusetsu-studio/front-notes
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Heading on the left, the three latest posts as ruled rows on the right (no thumbnails).
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--notes","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--notes"><!-- wp:group {"className":"zs-in zs-split zs-split--notes","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in zs-split zs-split--notes"><!-- wp:group {"className":"zs-notes__l sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-notes__l sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"xx-large","className":"zs-h2"} -->
<h2 class="wp-block-heading zs-h2 has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'notes_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body"} -->
<p class="zs-body"><?php echo esc_html( zusetsu_studio_t( 'notes_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"zs-qrows"} -->
<div class="wp-block-query zs-qrows"><!-- wp:post-template -->
<!-- wp:group {"className":"zs-row","layout":{"type":"default"}} -->
<div class="wp-block-group zs-row"><!-- wp:post-date {"format":"j M Y","className":"zs-date"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"zs-row__t"} /-->
<!-- wp:post-excerpt {"excerptLength":18,"className":"zs-row__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
