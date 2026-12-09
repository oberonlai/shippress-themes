<?php
/**
 * Title: Front: editor note and three case frames
 * Slug: tsuzuri-partners/front-proof
 * Categories: tsuzuri-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: A ruled editor note with the ghost word day 30, the report paragraphs, and three outline case frames with raised thumbnails.
 */
?>
<!-- wp:group {"anchor":"proof","tagName":"section","align":"full","className":"tp-sec tp-proof","layout":{"type":"default"}} -->
<section id="proof" class="wp-block-group alignfull tp-sec tp-proof"><!-- wp:group {"className":"tp-in tp-sechead","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-sechead"><!-- wp:heading {"level":2,"fontSize":"xx-large","className":"tp-word"} -->
<h2 class="wp-block-heading tp-word has-xx-large-font-size"><?php echo esc_html( tp_t( 'proof_h2' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"tp-in tp-proof__row","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-proof__row"><!-- wp:group {"className":"tp-note-wrap sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tp-note-wrap sp-reveal sp-reveal--up"><!-- wp:html -->
<p class="tp-ghost tp-ghost--day30" aria-hidden="true">day 30</p>
<!-- /wp:html --><!-- wp:group {"className":"tp-sheet tp-note","layout":{"type":"default"}} -->
<div class="wp-block-group tp-sheet tp-note"><!-- wp:paragraph {"fontSize":"large","className":"tp-note__q"} -->
<p class="tp-note__q has-large-font-size"><?php echo esc_html( tp_t( 'proof_quote' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-note__by"} -->
<p class="tp-note__by"><?php echo esc_html( tp_t( 'proof_by' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-note__facts"} -->
<p class="tp-note__facts"><?php echo esc_html( tp_t( 'proof_facts' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tp-proof__text","layout":{"type":"default"}} -->
<div class="wp-block-group tp-proof__text"><!-- wp:paragraph {"className":"tp-body"} -->
<p class="tp-body"><?php echo esc_html( tp_t( 'proof_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-body"} -->
<p class="tp-body"><?php echo esc_html( tp_t( 'proof_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tp-in tp-frames sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group tp-in tp-frames sp-stagger"><!-- wp:group {"anchor":"lantern","className":"sp-reveal sp-reveal--up tp-frame","layout":{"type":"default"}} -->
<div id="lantern" class="wp-block-group sp-reveal sp-reveal--up tp-frame"><!-- wp:group {"className":"tp-frame__thumb","layout":{"type":"default"}} -->
<div class="wp-block-group tp-frame__thumb"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"tp-frame__img"} -->
<figure class="wp-block-image size-large tp-frame__img"><img src="<?php echo tp_img( 'img-06.webp' ); ?>" alt="<?php echo tp_a( 'alt_img06' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"fontSize":"medium","className":"tp-frame__t"} -->
<h3 class="wp-block-heading tp-frame__t has-medium-font-size"><?php echo esc_html( tp_t( 'case1_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tp-frame__kind"} -->
<p class="tp-frame__kind"><?php echo esc_html( tp_t( 'case1_kind' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-frame__p"} -->
<p class="tp-frame__p"><?php echo esc_html( tp_t( 'case1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-link"} -->
<p class="tp-link"><a href="/cases/#lantern"><?php echo esc_html( tp_t( 'case_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"anchor":"fieldnote","className":"sp-reveal sp-reveal--up tp-frame","layout":{"type":"default"}} -->
<div id="fieldnote" class="wp-block-group sp-reveal sp-reveal--up tp-frame"><!-- wp:group {"className":"tp-frame__thumb","layout":{"type":"default"}} -->
<div class="wp-block-group tp-frame__thumb"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"tp-frame__img"} -->
<figure class="wp-block-image size-large tp-frame__img"><img src="<?php echo tp_img( 'img-07.webp' ); ?>" alt="<?php echo tp_a( 'alt_img07' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"fontSize":"medium","className":"tp-frame__t"} -->
<h3 class="wp-block-heading tp-frame__t has-medium-font-size"><?php echo esc_html( tp_t( 'case2_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tp-frame__kind"} -->
<p class="tp-frame__kind"><?php echo esc_html( tp_t( 'case2_kind' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-frame__p"} -->
<p class="tp-frame__p"><?php echo esc_html( tp_t( 'case2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-link"} -->
<p class="tp-link"><a href="/cases/#fieldnote"><?php echo esc_html( tp_t( 'case_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"anchor":"brightwell","className":"sp-reveal sp-reveal--up tp-frame","layout":{"type":"default"}} -->
<div id="brightwell" class="wp-block-group sp-reveal sp-reveal--up tp-frame"><!-- wp:group {"className":"tp-frame__thumb","layout":{"type":"default"}} -->
<div class="wp-block-group tp-frame__thumb"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"tp-frame__img"} -->
<figure class="wp-block-image size-large tp-frame__img"><img src="<?php echo tp_img( 'img-08.webp' ); ?>" alt="<?php echo tp_a( 'alt_img08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:heading {"level":3,"fontSize":"medium","className":"tp-frame__t"} -->
<h3 class="wp-block-heading tp-frame__t has-medium-font-size"><?php echo esc_html( tp_t( 'case3_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tp-frame__kind"} -->
<p class="tp-frame__kind"><?php echo esc_html( tp_t( 'case3_kind' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-frame__p"} -->
<p class="tp-frame__p"><?php echo esc_html( tp_t( 'case3_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tp-link"} -->
<p class="tp-link"><a href="/cases/#brightwell"><?php echo esc_html( tp_t( 'case_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
