<?php
/**
 * Title: Front: journal cards with pill filters
 * Slug: jikai-audio/front-journal
 * Categories: jikai-audio
 * Keywords: front page
 * Viewport Width: 1440
 * Inserter: no
 * Description: A hairline column head with a two-tone title and category pill filters, then the three latest notes as cards with a featured image, an underlined title, a category pill and hash tags.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--journal","anchor":"journal","layout":{"type":"default"}} -->
<section id="journal" class="wp-block-group alignfull ja-sec ja-sec--journal"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-jhead","layout":{"type":"default"}} -->
<div class="wp-block-group ja-jhead"><!-- wp:heading {"level":2,"className":"ja-h2 sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading ja-h2 sp-reveal sp-reveal--up"><?php echo esc_html( jikai_audio_t( 'jr_h_a' ) ); ?> <span class="ja-h2__b"><?php echo esc_html( jikai_audio_t( 'jr_h_b' ) ); ?></span></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ja-jhead__r","layout":{"type":"default"}} -->
<div class="wp-block-group ja-jhead__r"><!-- wp:paragraph {"className":"ja-jhead__p"} -->
<p class="ja-jhead__p"><?php echo esc_html( jikai_audio_t( 'jr_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="ja-filters"><a class="ja-filter is-active" href="<?php echo jikai_audio_url( '/news/' ); ?>" aria-current="true"><?php echo esc_html( jikai_audio_t( 'jr_f_all' ) ); ?></a><a class="ja-filter" href="<?php echo jikai_audio_url( '/category/craft/' ); ?>"><?php echo esc_html( jikai_audio_t( 'jr_f_craft' ) ); ?></a><a class="ja-filter" href="<?php echo jikai_audio_url( '/category/industry/' ); ?>"><?php echo esc_html( jikai_audio_t( 'jr_f_industry' ) ); ?></a></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"ja-jcards","layout":{"type":"default"}} -->
<div class="wp-block-query ja-jcards"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"ja-jcard sp-reveal sp-reveal--left","layout":{"type":"default"}} -->
<div class="wp-block-group ja-jcard sp-reveal sp-reveal--left"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1.91","className":"ja-jcard__img"} /-->

<!-- wp:post-title {"isLink":true,"level":3,"className":"ja-jcard__t"} /-->

<!-- wp:post-terms {"term":"category","className":"ja-jcard__c"} /-->

<!-- wp:post-terms {"term":"post_tag","separator":" ","className":"ja-jcard__h"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:html -->
<div class="ja-jfoot"><a class="ja-pd ja-pd--sm" href="<?php echo jikai_audio_url( '/news/' ); ?>"><span class="ja-pd__pill"><?php echo esc_html( jikai_audio_t( 'jr_more' ) ); ?></span><span class="ja-pd__disc"><svg viewBox="0 0 22 22" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 11h15M12.5 5.5L18 11l-5.5 5.5"/></svg></span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
