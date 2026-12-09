<?php
/**
 * Title: Front: the inbox after the welcome
 * Slug: tsuzuri-partners/front-inbox
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Problem block: three paragraphs beside a tilted inbox sheet with the ghost word unread.
 */
?>
<!-- wp:group {"anchor":"inbox","tagName":"section","align":"full","className":"tp-sec tp-inbox","layout":{"type":"default"}} -->
<section id="inbox" class="wp-block-group alignfull tp-sec tp-inbox"><!-- wp:group {"className":"tp-in tp-inbox__grid","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-inbox__grid"><!-- wp:group {"className":"sp-reveal sp-reveal--up tp-inbox__text","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up tp-inbox__text"><!-- wp:paragraph {"className":"tp-eyebrow tp-eyebrow--dash"} -->
<p class="tp-eyebrow tp-eyebrow--dash"><?php echo esc_html( tp_t( 'inbox_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"x-large","className":"tp-h2"} -->
<h2 class="wp-block-heading tp-h2 has-x-large-font-size"><?php echo esc_html( tp_t( 'inbox_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tp-body"} -->
<p class="tp-body"><?php echo esc_html( tp_t( 'inbox_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-body"} -->
<p class="tp-body"><?php echo esc_html( tp_t( 'inbox_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-body"} -->
<p class="tp-body"><?php echo esc_html( tp_t( 'inbox_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sp-reveal sp-reveal--up tp-inbox__media","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up tp-inbox__media"><!-- wp:html -->
<p class="tp-ghost tp-ghost--unread" aria-hidden="true">unread</p>
<!-- /wp:html --><!-- wp:group {"className":"tp-sheet tp-sheet--inbox","layout":{"type":"default"}} -->
<div class="wp-block-group tp-sheet tp-sheet--inbox"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"tp-sheet__img"} -->
<figure class="wp-block-image size-large tp-sheet__img"><img src="<?php echo tp_img( 'img-02.webp' ); ?>" alt="<?php echo tp_a( 'alt_img02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
