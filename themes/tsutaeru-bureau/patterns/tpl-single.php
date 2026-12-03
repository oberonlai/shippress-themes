<?php
/**
 * Title: Template: single note
 * Slug: tsutaeru-bureau/tpl-single
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink opener with the post title, category chip and date, and a white 760px panel with a flush featured image, text, tags and a red Send a brief bar.
 */
?>
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:post-title {"level":1,"className":"tb-opener__t tb-opener__t--post"} /--><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:group {"className":"tb-opener__meta","layout":{"type":"default"}} -->
<div class="wp-block-group tb-opener__meta">
<!-- wp:post-terms {"term":"category","className":"tb-opener__c"} /--><!-- wp:post-date {"className":"tb-opener__sub"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-panel tb-panel--text tb-panel--post","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-panel--text tb-panel--post">
<!-- wp:post-featured-image {"className":"tb-panel__feat"} /--><!-- wp:group {"className":"tb-post__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-post__body">
<!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"tb-tags"} /--></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-bar"} -->
<p class="tb-bar"><a href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'tpl_send' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
