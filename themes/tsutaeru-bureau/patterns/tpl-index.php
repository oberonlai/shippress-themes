<?php
/**
 * Title: Template: notes list
 * Slug: tsutaeru-bureau/tpl-index
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink opener, post cards with red bars and a white archive panel with category chip, date, title and excerpt.
 */
?>
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":1,"className":"tb-opener__t"} -->
<h1 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_archive_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_archive_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:query {"queryId":3,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"tb-query tb-query--cards"} -->
<div class="wp-block-query tb-query tb-query--cards"><!-- wp:post-template {"className":"tb-cards"} -->
<!-- wp:group {"className":"tb-card","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card"><!-- wp:post-featured-image {"isLink":true,"className":"tb-card__img"} /-->
<!-- wp:group {"className":"tb-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-card__body"><!-- wp:post-title {"isLink":true,"level":3,"className":"tb-card__h"} /-->
<!-- wp:post-excerpt {"excerptLength":28,"className":"tb-card__p"} /--></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_cards_cta' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:group {"className":"tb-panel tb-archive","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-archive">
<!-- wp:heading {"level":2,"className":"tb-panel__h"} -->
<h2 class="wp-block-heading tb-panel__h"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_all_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:query {"queryId":4,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"tb-query"} -->
<div class="wp-block-query tb-query"><!-- wp:post-template -->
<!-- wp:group {"className":"tb-qrow","layout":{"type":"default"}} -->
<div class="wp-block-group tb-qrow"><!-- wp:group {"className":"tb-qrow__meta","layout":{"type":"default"}} -->
<div class="wp-block-group tb-qrow__meta"><!-- wp:post-terms {"term":"category","className":"tb-qrow__c"} /--><!-- wp:post-date {"className":"tb-qrow__d"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":3,"className":"tb-qrow__t"} /-->
<!-- wp:post-excerpt {"className":"tb-qrow__x"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
