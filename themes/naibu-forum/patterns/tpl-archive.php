<?php
/**
 * Title: Template: notices
 * Slug: naibu-forum/tpl-archive
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Archive head, dated rows with dot-pill chips and an explanatory note.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-phead","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-phead"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'feed_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display-l","className":"nf-h1 nf-h1--page"} -->
<h1 class="wp-block-heading nf-h1 nf-h1--page has-display-l-font-size"><?php echo esc_html( naibu_forum_t( 'archive_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-lead nf-lead--page"} -->
<p class="nf-lead nf-lead--page"><?php echo esc_html( naibu_forum_t( 'archive_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--cool","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--cool"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:query {"queryId":1,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"nf-feed--page"} -->
<div class="wp-block-query nf-feed--page"><!-- wp:post-template {"className":"nf-rows"} -->
<!-- wp:group {"className":"nf-row","layout":{"type":"default"}} -->
<div class="wp-block-group nf-row"><!-- wp:post-date {"format":"D j M","className":"nf-row__d"} /--><!-- wp:post-terms {"term":"category","className":"nf-pill nf-pill--s"} /--><!-- wp:post-title {"level":3,"isLink":true,"className":"nf-row__t"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"className":"nf-pager"} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--paper","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--paper"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-cols nf-cols--note","layout":{"type":"default"}} -->
<div class="wp-block-group nf-cols nf-cols--note"><!-- wp:group {"className":"nf-cols__c","layout":{"type":"default"}} -->
<div class="wp-block-group nf-cols__c"><!-- wp:heading {"level":3,"fontSize":"title","className":"nf-led__h"} -->
<h3 class="wp-block-heading nf-led__h has-title-font-size"><?php echo esc_html( naibu_forum_t( 'ci_notices_0_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_notices_0_0' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_notices_0_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_notices_0_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_notices_0_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_notices_0_4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-cols__c","layout":{"type":"default"}} -->
<div class="wp-block-group nf-cols__c"><!-- wp:heading {"level":3,"fontSize":"title","className":"nf-led__h"} -->
<h3 class="wp-block-heading nf-led__h has-title-font-size"><?php echo esc_html( naibu_forum_t( 'ci_notices_1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_notices_1_0' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_notices_1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_notices_1_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
