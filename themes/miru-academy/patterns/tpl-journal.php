<?php
/**
 * Title: Template: journal list
 * Slug: miru-academy/tpl-journal
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Template: journal list
 */
?>
<!-- wp:group {"tagName":"div","align":"full","className":"mi-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mi-pagehead"><!-- wp:group {"className":"mi-pagehead__in mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-pagehead__in mi-wrap"><!-- wp:heading {"level":1,"className":"mi-h1"} -->
<h1 class="wp-block-heading mi-h1"><?php echo esc_html( miru_academy_t( 'tpl_journal' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:paragraph {"className":"mi-lede"} -->
<p class="mi-lede"><?php echo esc_html( miru_academy_t( 'journal_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec mi-week","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec mi-week"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:group {"className":"mi-week__cols sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__cols sp-stagger"><!-- wp:group {"className":"mi-week__col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__col sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-numdisc"} -->
<p class="mi-numdisc">1</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-week__t"} -->
<h3 class="wp-block-heading mi-week__t"><?php echo esc_html( miru_academy_t( 'journal_1h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-week__d"} -->
<p class="mi-week__d"><mark class="miru-marker"><?php echo esc_html( miru_academy_t( 'journal_1m' ) ); ?></mark><?php echo esc_html( miru_academy_t( 'journal_1b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-week__col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__col sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-numdisc"} -->
<p class="mi-numdisc">2</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-week__t"} -->
<h3 class="wp-block-heading mi-week__t"><?php echo esc_html( miru_academy_t( 'journal_2h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-week__d"} -->
<p class="mi-week__d"><mark class="miru-marker"><?php echo esc_html( miru_academy_t( 'journal_2m' ) ); ?></mark><?php echo esc_html( miru_academy_t( 'journal_2b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-week__col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mi-week__col sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"mi-numdisc"} -->
<p class="mi-numdisc">3</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"mi-week__t"} -->
<h3 class="wp-block-heading mi-week__t"><?php echo esc_html( miru_academy_t( 'journal_3h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-week__d"} -->
<p class="mi-week__d"><mark class="miru-marker"><?php echo esc_html( miru_academy_t( 'journal_3m' ) ); ?></mark><?php echo esc_html( miru_academy_t( 'journal_3b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"div","align":"full","className":"mi-sec","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mi-sec"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:query {"queryId":2,"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"mi-posts mi-posts--grid"} -->
<div class="wp-block-query mi-posts mi-posts--grid"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"mi-post","layout":{"type":"default"}} -->
<div class="wp-block-group mi-post"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"mi-post__img"} /-->

<!-- wp:group {"className":"mi-post__body","layout":{"type":"default"}} -->
<div class="wp-block-group mi-post__body"><!-- wp:post-date {"className":"mi-post__date"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"mi-post__t"} /-->

<!-- wp:post-excerpt {"className":"mi-post__x"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( miru_academy_t( 'tpl_none' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
