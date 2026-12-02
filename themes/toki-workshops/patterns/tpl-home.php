<?php
/**
 * Title: Template: tpl-home
 * Slug: toki-workshops/tpl-home
 * Categories: toki-workshops
 * Keywords: template
 * Viewport Width: 1440
 * Inserter: no
 * Description: Posts page: mini photo window head and dated hairline rows.
 */
?>
<!-- wp:group {"tagName":"main","className":"tk-main","layout":{"type":"default"}} -->
<main class="wp-block-group tk-main"><!-- wp:group {"className":"tk-phead tk-mw","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull tk-phead tk-mw"><!-- wp:group {"className":"tk-wide tk-mw__in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-wide tk-mw__in"><!-- wp:html -->
<figure class="tk-mw__win"><img src="<?php echo toki_workshops_img( 'p07.webp' ); ?>" alt="<?php echo toki_workshops_a( 'alt_p07' ); ?>" width="1567" height="664" style="object-position:50% 50%" fetchpriority="high"/></figure>
<!-- /wp:html --><!-- wp:group {"className":"tk-mw__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tk-mw__panel"><!-- wp:heading {"level":1,"className":"tk-h1 tk-h1--page"} -->
<h1 class="wp-block-heading tk-h1 tk-h1--page"><?php echo esc_html( toki_workshops_t( 'nw_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tk-mw__sub"} -->
<p class="tk-mw__sub"><?php echo esc_html( toki_workshops_t( 'nw_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="tk-mw__idx"><a class="tk-seg tk-seg--1" href="#latest"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'nw_i1_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'nw_i1_d' ) ); ?></span></a><a class="tk-seg tk-seg--2" href="<?php echo toki_workshops_url( '/category/cohorts/' ); ?>"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'nw_i2_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'nw_i2_d' ) ); ?></span></a><a class="tk-seg tk-seg--3" href="<?php echo toki_workshops_url( '/category/practice/' ); ?>"><span class="tk-seg__bar"><span class="tk-fill"></span></span><span class="tk-seg__n"><?php echo esc_html( toki_workshops_t( 'nw_i3_n' ) ); ?></span><span class="tk-seg__d"><?php echo esc_html( toki_workshops_t( 'nw_i3_d' ) ); ?></span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"tk-sec tk-sec--page","tagName":"section","align":"full","anchor":"latest","layout":{"type":"default"}} -->
<section id="latest" class="wp-block-group alignfull tk-sec tk-sec--page"><!-- wp:group {"className":"tk-in","layout":{"type":"default"}} -->
<div class="wp-block-group tk-in"><!-- wp:html -->
<p class="tk-word sp-stagger" role="img" aria-label="News"><span class="sp-reveal sp-reveal--up" aria-hidden="true">N</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">e</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">w</span><span class="sp-reveal sp-reveal--up" aria-hidden="true">s</span></p>
<!-- /wp:html --><!-- wp:paragraph {"className":"tk-lead"} -->
<p class="tk-lead"><?php echo esc_html( toki_workshops_t( 'nw_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"tk-list","layout":{"type":"default"}} -->
<div class="wp-block-query tk-list"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"tk-row tk-row--post","layout":{"type":"default"}} -->
<div class="wp-block-group tk-row tk-row--post"><!-- wp:post-date {"className":"tk-row__d"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"tk-row__h"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( toki_workshops_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group --></main>
<!-- /wp:group -->
