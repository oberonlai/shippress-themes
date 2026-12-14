<?php
/**
 * Title: Template: page not found
 * Slug: shanai-academy/tpl-404
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ruled head with a way back.
 */
?>
<!-- wp:group {"className":"sa-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-phead"><!-- wp:group {"className":"sa-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-phead__grid"><!-- wp:heading {"level":1,"className":"sa-phead__h"} -->
<h1 class="wp-block-heading sa-phead__h"><span class="sa-phead__l"><?php echo esc_html( shanai_academy_t( 'nf_a' ) ); ?></span><span class="sa-phead__rule"></span><span class="sa-phead__r"><?php echo esc_html( shanai_academy_t( 'nf_b' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-in sa-phead__lead","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-phead__lead"><!-- wp:paragraph {"className":"sa-lead sa-lead--dark"} -->
<p class="sa-lead sa-lead--dark"><?php echo esc_html( shanai_academy_t( 'nf_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-in sa-nf","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-nf"><!-- wp:paragraph {"className":"sa-link"} -->
<p class="sa-link"><a href="/"><?php echo esc_html( shanai_academy_t( 'nf_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
