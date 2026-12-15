<?php
/**
 * Title: Home: from the journal
 * Slug: mentena-academy/front-journal
 * Categories: mentena-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three latest posts as ruled text rows: date and title.
 */
?>
<!-- wp:group {"tagName":"section","className":"ma-sec ma-sec--journal","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ma-sec ma-sec--journal"><!-- wp:group {"className":"ma-col","layout":{"type":"default"}} -->
<div class="wp-block-group ma-col"><!-- wp:group {"className":"sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ma-h2"} -->
<h2 class="wp-block-heading ma-h2 has-x-large-font-size"><?php echo esc_html( mentena_academy_t( 'jr_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"ma-jq"} -->
<div class="wp-block-query ma-jq"><!-- wp:post-template {"className":"ma-jrows"} -->
<!-- wp:group {"className":"ma-jrow","layout":{"type":"default"}} -->
<div class="wp-block-group ma-jrow"><!-- wp:post-date {"format":"j M Y","className":"ma-jrow__d"} /--><!-- wp:post-title {"level":3,"isLink":true,"className":"ma-jrow__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:paragraph {"className":"ma-more"} -->
<p class="ma-more"><a href="/journal/"><?php echo esc_html( mentena_academy_t( 'jr_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
