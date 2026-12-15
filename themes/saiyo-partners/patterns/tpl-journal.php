<?php
/**
 * Title: Template: journal (posts page)
 * Slug: saiyo-partners/tpl-journal
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Journal listing with post cards and how a note gets published.
 */
?>
<!-- wp:group {"className":"sy-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-phead"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'c_journal_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--page"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--page"><?php echo esc_html( saiyo_partners_t( 'c_journal_t' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( saiyo_partners_t( 'c_journal_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-nbar","layout":{"type":"default"}} -->
<div class="wp-block-group sy-nbar"><!-- wp:paragraph {"className":"sy-chip sy-chip--line"} -->
<p class="sy-chip sy-chip--line"><?php echo esc_html( saiyo_partners_t( 'nx_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-nbar__t"} -->
<p class="sy-nbar__t"><a href="/newsletter/"><?php echo esc_html( saiyo_partners_t( 'nx_journal' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-bar__go"} -->
<p class="sy-bar__go"><a class="sy-disc" href="/newsletter/" aria-label="<?php echo saiyo_partners_a( 'nx_go' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-listing","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-listing"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:query {"queryId":1,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"sy-q"} -->
<div class="wp-block-query sy-q"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"sy-post sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-post sp-reveal sp-reveal--up"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5","className":"sy-post__img"} /-->
<!-- wp:post-date {"format":"j M Y","className":"sy-post__meta"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"sy-h4"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"sy-post__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-csw sy-csw--g","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-csw sy-csw--g"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_journal_s0_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_journal_s0_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_journal_s0_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_journal_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_journal_s1_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_journal_s1_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
