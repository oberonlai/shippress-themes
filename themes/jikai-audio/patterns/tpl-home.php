<?php
/**
 * Title: Template: News list
 * Slug: jikai-audio/tpl-home
 * Categories: jikai-audio
 * Keywords: posts
 * Viewport Width: 1440
 * Inserter: no
 * Description: The News (posts page) template: a plain wine head, a dark band with the category rail beside three-column post cards, and three notes on what each category covers.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-phead ja-phead--simple","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-phead ja-phead--simple"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:heading {"level":1,"className":"ja-h1 ja-h1--page"} -->
<h1 class="wp-block-heading ja-h1 ja-h1--page"><?php echo esc_html( jikai_audio_t( 'jr_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-phead__lede"} -->
<p class="ja-phead__lede"><?php echo esc_html( jikai_audio_t( 'jr_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--index ja-sec--news","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-sec--index ja-sec--news"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-index","layout":{"type":"default"}} -->
<div class="wp-block-group ja-index"><!-- wp:html -->
<nav class="ja-rail" aria-label="<?php echo jikai_audio_a( 'nz_rail_a' ); ?>"><p class="ja-rail__label"><?php echo esc_html( jikai_audio_t( 'nz_rail_l' ) ); ?></p><ul class="ja-rail__list"><li class="is-active"><a href="<?php echo jikai_audio_url( '/news/' ); ?>" aria-current="true"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'all' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'nz_all' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/category/craft/' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'narrative' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'nz_c1' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/category/industry/' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'roundtable' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'nz_c2' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/category/studio-notes/' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'field' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'nz_c3' ) ); ?></span></a></li></ul></nav>
<!-- /wp:html --><!-- wp:group {"className":"ja-index__main","layout":{"type":"default"}} -->
<div class="wp-block-group ja-index__main"><!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"className":"ja-nposts","layout":{"type":"default"}} -->
<div class="wp-block-query ja-nposts"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"ja-scard","layout":{"type":"default"}} -->
<div class="wp-block-group ja-scard"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1.96","className":"ja-scard__img"} /-->

<!-- wp:post-terms {"term":"category","className":"ja-scard__c"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"ja-scard__t"} /-->

<!-- wp:post-excerpt {"excerptLength":22,"className":"ja-scard__x"} /-->

<!-- wp:post-terms {"term":"post_tag","separator":" ","className":"ja-scard__h"} /-->

<!-- wp:post-date {"className":"ja-scard__e"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html( jikai_audio_t( 'nothing' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--rows ja-sec--first","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-sec--rows ja-sec--first"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-notes","layout":{"type":"default"}} -->
<div class="wp-block-group ja-notes"><!-- wp:group {"className":"ja-nnote","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nnote"><!-- wp:heading {"level":3,"className":"ja-info__h"} -->
<h3 class="wp-block-heading ja-info__h"><?php echo esc_html( jikai_audio_t( 'nz_n1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'nz_n1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'nz_n1_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-nnote","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nnote"><!-- wp:heading {"level":3,"className":"ja-info__h"} -->
<h3 class="wp-block-heading ja-info__h"><?php echo esc_html( jikai_audio_t( 'nz_n2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'nz_n2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'nz_n2_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-nnote","layout":{"type":"default"}} -->
<div class="wp-block-group ja-nnote"><!-- wp:heading {"level":3,"className":"ja-info__h"} -->
<h3 class="wp-block-heading ja-info__h"><?php echo esc_html( jikai_audio_t( 'nz_n3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'nz_n3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-info__p"} -->
<p class="ja-info__p"><?php echo esc_html( jikai_audio_t( 'nz_n3_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
