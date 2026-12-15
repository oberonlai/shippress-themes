<?php
/**
 * Title: Home: the long table
 * Slug: genko-coach/front-band
 * Categories: genko-coach
 * Keywords: parallax, photograph, quote
 * Viewport Width: 1440
 * Description: A full-width photograph band with slow parallax and a white sheet holding the studio principle; the sheet is not in the moving layer.
 */
?>
<!-- wp:cover {"url":"<?php echo genko_coach_img( 'band-table.webp' ); ?>","dimRatio":0,"isDark":false,"align":"full","className":"gk-longtable sp-parallax"} -->
<div class="wp-block-cover alignfull is-light gk-longtable sp-parallax"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo genko_coach_a( 'alt_p08' ); ?>" src="<?php echo genko_coach_img( 'band-table.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"gk-sheet2","layout":{"type":"default"}} -->
<div class="wp-block-group gk-sheet2"><!-- wp:paragraph {"className":"gk-label"} -->
<p class="gk-label"><?php echo esc_html( genko_coach_t( 'lbl_table' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-principle"} -->
<p class="gk-principle"><?php echo esc_html( genko_coach_t( 'table_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gk-attrib"} -->
<p class="gk-attrib"><?php echo esc_html( genko_coach_t( 'table_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
