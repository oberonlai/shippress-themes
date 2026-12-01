<?php
/**
 * Title: Archive: news and notes
 * Slug: kurashi-clinic/archive-notes
 * Categories: kurashi-clinic
 * Keywords: clinic, news, notes, archive
 * Viewport Width: 1440
 * Description: Page head in the pale band, then the notes as hairline rows with date, category chip and title, with pagination.
 */
?>
<!-- wp:group {"className":"kc-pagehead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pagehead"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:heading {"level":1,"className":"kc-h1"} -->
<h1 class="wp-block-heading kc-h1"><?php echo esc_html( kurashi_clinic_t( 'news_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:pattern {"slug":"kurashi-clinic/archive-list"} /-->
