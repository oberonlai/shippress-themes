<?php
/**
 * Title: Template: search
 * Slug: mentena-academy/tpl-search
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Search field and result rows.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-phead","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-phead"><!-- wp:group {"className":"ma-in","layout":{"type":"default"}} -->
<div class="wp-block-group ma-in"><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"ma-h1 ma-h1--page"} -->
<h1 class="wp-block-heading ma-h1 ma-h1--page has-xx-large-font-size"><mark style="background-color:rgba(0,0,0,0)" class="ma-l1 has-inline-color has-accent-text-color"><?php echo esc_html( mentena_academy_t( 'sr_l1' ) ); ?></mark><br><strong><?php echo esc_html( mentena_academy_t( 'sr_l2' ) ); ?></strong></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","className":"ma-sec","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec"><!-- wp:group {"className":"ma-col","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col"><!-- wp:search {"label":"Search","showLabel":false,"buttonText":"Search","className":"ma-search"} /-->
<!-- wp:query {"queryId":3,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ma-jq"} -->
<div class="wp-block-query ma-jq"><!-- wp:post-template {"className":"ma-jrows"} -->
<!-- wp:group {"className":"ma-jrow","layout":{"type":"default"}} -->
<div class="wp-block-group ma-jrow"><!-- wp:post-date {"format":"j M Y","className":"ma-jrow__d"} /--><!-- wp:post-title {"level":3,"isLink":true,"className":"ma-jrow__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
