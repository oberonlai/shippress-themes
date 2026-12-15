<?php
/**
 * Title: Front: parallax band
 * Slug: seiyaku-academy/front-band
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed parallax photo of a deal room with a cobalt quote panel.
 */
?>
<!-- wp:group {"className":"sy-bandwrap","anchor":"voices","align":"full","layout":{"type":"default"}} -->
<div id="voices" class="wp-block-group alignfull sy-bandwrap"><!-- wp:cover {"url":"<?php echo seiyaku_academy_img( 'band-deal-room.webp' ); ?>","dimRatio":0,"focalPoint":{"x":0.5,"y":0.6},"minHeight":640,"minHeightUnit":"px","isDark":false,"className":"sy-band sp-parallax","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light sy-band sp-parallax" style="min-height:640px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( seiyaku_academy_t( 'a81fab2d1' ) ); ?>" src="<?php echo seiyaku_academy_img( 'band-deal-room.webp' ); ?>" style="object-position:50% 60%" data-object-fit="cover" data-object-position="50% 60%"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"sy-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-band__in"><!-- wp:group {"className":"sy-quote","layout":{"type":"default"}} -->
<div class="wp-block-group sy-quote"><!-- wp:paragraph {"className":"sy-quote__t"} -->
<p class="sy-quote__t"><?php echo esc_html( seiyaku_academy_t( 'k296ac411' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-quote__n"} -->
<p class="sy-quote__n"><?php echo esc_html( seiyaku_academy_t( 'k121067db' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-quote__s"} -->
<p class="sy-quote__s"><?php echo esc_html( seiyaku_academy_t( 'ka5c3c7dc' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->
