<?php
/**
 * Title: Front: studio hours and the room
 * Slug: koeage-academy/front-hours
 * Categories: koeage-academy
 * Keywords: front page, hours
 * Viewport Width: 1440
 * Inserter: no
 * Description: Studio photograph with a small diagonal cut on its left edge beside the heading, a paragraph, a hours list and a secondary button.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec ka-hours","anchor":"hours","layout":{"type":"default"}} -->
<section id="hours" class="wp-block-group alignfull ka-sec ka-hours"><!-- wp:group {"className":"ka-wrap ka-split","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-split"><!-- wp:group {"className":"ka-cut ka-cut--sm","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cut ka-cut--sm"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo koeage_academy_img( 's1.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_s1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-split__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ka-split__tx"><!-- wp:paragraph {"className":"ka-eyebrow"} -->
<p class="ka-eyebrow"><?php echo esc_html( koeage_academy_t( 'hours_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left"><?php echo esc_html( koeage_academy_t( 'hours_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'hours_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<dl class="ka-dl"><div><dt><?php echo esc_html( koeage_academy_t( 'dl_1_t' ) ); ?></dt><dd><?php echo esc_html( koeage_academy_t( 'dl_1_d' ) ); ?></dd></div><div><dt><?php echo esc_html( koeage_academy_t( 'dl_2_t' ) ); ?></dt><dd><?php echo esc_html( koeage_academy_t( 'dl_2_d' ) ); ?></dd></div><div><dt><?php echo esc_html( koeage_academy_t( 'dl_3_t' ) ); ?></dt><dd><?php echo esc_html( koeage_academy_t( 'dl_3_d' ) ); ?></dd></div><div><dt><?php echo esc_html( koeage_academy_t( 'dl_4_t' ) ); ?></dt><dd><?php echo esc_html( koeage_academy_t( 'dl_4_d' ) ); ?></dd></div><div><dt><?php echo esc_html( koeage_academy_t( 'dl_5_t' ) ); ?></dt><dd><?php echo esc_html( koeage_academy_t( 'dl_5_d' ) ); ?></dd></div><div><dt><?php echo esc_html( koeage_academy_t( 'dl_6_t' ) ); ?></dt><dd><?php echo esc_html( koeage_academy_t( 'dl_6_d' ) ); ?></dd></div></dl>
<!-- /wp:html --><!-- wp:paragraph {"className":"ka-addr"} -->
<p class="ka-addr"><?php echo esc_html( koeage_academy_t( 'f_addr_1' ) ); ?>, <?php echo esc_html( koeage_academy_t( 'f_addr_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ka-btns"} -->
<div class="wp-block-buttons ka-btns"><!-- wp:button {"className":"ka-btn ka-btn--sec"} -->
<div class="wp-block-button ka-btn ka-btn--sec"><a class="wp-block-button__link wp-element-button" href="<?php echo koeage_academy_url( '/studio/' ); ?>"><?php echo esc_html( koeage_academy_t( 'hours_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
