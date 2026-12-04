<?php
/**
 * Title: Page: Shows
 * Slug: jikai-audio/page-shows
 * Categories: jikai-audio
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Shows inner page: inner head with ring medallions and format cells, then a dark band with the icon rail beside six show cards (underlined titles, grey pill tag, hash links) grouped by format.
 */
?>
<!-- wp:group {"align":"full","className":"ja-ihead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ja-ihead"><!-- wp:group {"className":"ja-ihead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ja-ihead__fig"} -->
<figure class="wp-block-image size-full ja-ihead__fig"><img src="<?php echo jikai_audio_img( 'p09.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p09' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__row","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__row"><!-- wp:group {"className":"ja-ihead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__panel"><!-- wp:paragraph {"className":"ja-ihead__eyebrow"} -->
<p class="ja-ihead__eyebrow"><?php echo esc_html( jikai_audio_t( 'nav_shows' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ja-ihead__h1"} -->
<h1 class="wp-block-heading ja-ihead__h1"><span class="ja-l1"><?php echo esc_html( jikai_audio_t( 'sh_h_a' ) ); ?></span> <span class="ja-l2"><?php echo esc_html( jikai_audio_t( 'sh_h_b' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-ihead__lede"} -->
<p class="ja-ihead__lede"><?php echo esc_html( jikai_audio_t( 'sh_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__bar"><!-- wp:html -->
<div class="ja-rings ja-rings--ih"><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'sh_r1_l' ) ); ?></p><p class="ja-ring__n sp-count">38</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'sh_r1_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'sh_r2_l' ) ); ?></p><p class="ja-ring__n sp-count">412</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'sh_r2_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'sh_r3_l' ) ); ?></p><p class="ja-ring__n sp-count">4</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'sh_r3_u' ) ); ?></p></div></div><div class="ja-fcells ja-fcells--ih"><a class="ja-fcell" href="<?php echo jikai_audio_url( '/shows/#interview' ); ?>"><span class="ja-fcell__n">01</span><span class="ja-fcell__t"><?php echo esc_html( jikai_audio_t( 'fmt_1' ) ); ?></span><span class="ja-fcell__s"><?php echo esc_html( jikai_audio_t( 'fmt_1_s' ) ); ?></span></a><a class="ja-fcell" href="<?php echo jikai_audio_url( '/shows/#roundtable' ); ?>"><span class="ja-fcell__n">02</span><span class="ja-fcell__t"><?php echo esc_html( jikai_audio_t( 'fmt_2' ) ); ?></span><span class="ja-fcell__s"><?php echo esc_html( jikai_audio_t( 'fmt_2_s' ) ); ?></span></a><a class="ja-fcell" href="<?php echo jikai_audio_url( '/shows/#narrative' ); ?>"><span class="ja-fcell__n">03</span><span class="ja-fcell__t"><?php echo esc_html( jikai_audio_t( 'fmt_3' ) ); ?></span><span class="ja-fcell__s"><?php echo esc_html( jikai_audio_t( 'fmt_3_s' ) ); ?></span></a><a class="ja-fcell" href="<?php echo jikai_audio_url( '/shows/#field' ); ?>"><span class="ja-fcell__n">04</span><span class="ja-fcell__t"><?php echo esc_html( jikai_audio_t( 'fmt_4' ) ); ?></span><span class="ja-fcell__s"><?php echo esc_html( jikai_audio_t( 'fmt_4_s' ) ); ?></span></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--index ja-sec--shows","anchor":"all","layout":{"type":"default"}} -->
<section id="all" class="wp-block-group alignfull ja-sec ja-sec--index ja-sec--shows"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-index","layout":{"type":"default"}} -->
<div class="wp-block-group ja-index"><!-- wp:html -->
<nav class="ja-rail" aria-label="<?php echo jikai_audio_a( 'idx_rail_label' ); ?>"><p class="ja-rail__label"><?php echo esc_html( jikai_audio_t( 'idx_label' ) ); ?></p><ul class="ja-rail__list"><li class="is-active"><a href="<?php echo jikai_audio_url( '/shows/#all' ); ?>" aria-current="true"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'all' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'idx_all' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/shows/#interview' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'interview' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'fmt_1' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/shows/#roundtable' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'roundtable' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'fmt_2' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/shows/#narrative' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'narrative' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'fmt_3' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/shows/#field' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'field' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'fmt_4' ) ); ?></span></a></li></ul></nav>
<!-- /wp:html --><!-- wp:group {"className":"ja-index__main","layout":{"type":"default"}} -->
<div class="wp-block-group ja-index__main"><!-- wp:group {"className":"ja-sgroup","anchor":"interview","layout":{"type":"default"}} -->
<div id="interview" class="wp-block-group ja-sgroup"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark ja-h2--sm"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark ja-h2--sm"><?php echo esc_html( jikai_audio_t( 'fmt_1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<div class="ja-scards ja-scards--two"><article class="ja-scard"><span class="ja-scard__img"><img src="<?php echo jikai_audio_img( 'p07.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p07' ); ?>" width="800" height="408" loading="eager"/></span><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_c1' ) ); ?></p><h3 class="ja-scard__t"><span><?php echo esc_html( jikai_audio_t( 'sh_t1' ) ); ?></span></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'fmt_1' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_hs1' ) ); ?></p><p class="ja-scard__e"><?php echo esc_html( jikai_audio_t( 'sh_e1' ) ); ?></p></article><article class="ja-scard"><span class="ja-scard__img"><img src="<?php echo jikai_audio_img( 'p02.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p02' ); ?>" width="800" height="408" loading="eager"/></span><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_c2' ) ); ?></p><h3 class="ja-scard__t"><span><?php echo esc_html( jikai_audio_t( 'sh_t2' ) ); ?></span></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'fmt_1' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_hs2' ) ); ?></p><p class="ja-scard__e"><?php echo esc_html( jikai_audio_t( 'sh_e2' ) ); ?></p></article></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g1_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-sgroup","anchor":"roundtable","layout":{"type":"default"}} -->
<div id="roundtable" class="wp-block-group ja-sgroup"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark ja-h2--sm"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark ja-h2--sm"><?php echo esc_html( jikai_audio_t( 'fmt_2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<div class="ja-scards ja-scards--two"><article class="ja-scard"><span class="ja-scard__img"><img src="<?php echo jikai_audio_img( 'p08.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p08' ); ?>" width="800" height="408" loading="eager"/></span><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_c3' ) ); ?></p><h3 class="ja-scard__t"><span><?php echo esc_html( jikai_audio_t( 'sh_t3' ) ); ?></span></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'fmt_2' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_hs3' ) ); ?></p><p class="ja-scard__e"><?php echo esc_html( jikai_audio_t( 'sh_e3' ) ); ?></p></article><article class="ja-scard"><span class="ja-scard__img"><img src="<?php echo jikai_audio_img( 'p03.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p03' ); ?>" width="800" height="408" loading="eager"/></span><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_c4' ) ); ?></p><h3 class="ja-scard__t"><span><?php echo esc_html( jikai_audio_t( 'sh_t4' ) ); ?></span></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'fmt_2' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_hs4' ) ); ?></p><p class="ja-scard__e"><?php echo esc_html( jikai_audio_t( 'sh_e4' ) ); ?></p></article></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g2_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g2_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-sgroup","anchor":"narrative","layout":{"type":"default"}} -->
<div id="narrative" class="wp-block-group ja-sgroup"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark ja-h2--sm"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark ja-h2--sm"><?php echo esc_html( jikai_audio_t( 'fmt_3' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<div class="ja-scards ja-scards--two"><article class="ja-scard"><span class="ja-scard__img"><img src="<?php echo jikai_audio_img( 'p04.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p04' ); ?>" width="800" height="408" loading="eager"/></span><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_c5' ) ); ?></p><h3 class="ja-scard__t"><span><?php echo esc_html( jikai_audio_t( 'sh_t5' ) ); ?></span></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'fmt_3' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_hs5' ) ); ?></p><p class="ja-scard__e"><?php echo esc_html( jikai_audio_t( 'sh_e5' ) ); ?></p></article></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g3_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-sgroup","anchor":"field","layout":{"type":"default"}} -->
<div id="field" class="wp-block-group ja-sgroup"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark ja-h2--sm"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark ja-h2--sm"><?php echo esc_html( jikai_audio_t( 'fmt_4' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<div class="ja-scards ja-scards--two"><article class="ja-scard"><span class="ja-scard__img"><img src="<?php echo jikai_audio_img( 'p05.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p05' ); ?>" width="800" height="408" loading="eager"/></span><p class="ja-scard__c"><?php echo esc_html( jikai_audio_t( 'sh_c6' ) ); ?></p><h3 class="ja-scard__t"><span><?php echo esc_html( jikai_audio_t( 'sh_t6' ) ); ?></span></h3><p class="ja-scard__tag"><span class="ja-tag"><?php echo esc_html( jikai_audio_t( 'fmt_4' ) ); ?></span></p><p class="ja-scard__h"><?php echo esc_html( jikai_audio_t( 'sh_hs6' ) ); ?></p><p class="ja-scard__e"><?php echo esc_html( jikai_audio_t( 'sh_e6' ) ); ?></p></article></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g4_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-sgroup__p"} -->
<p class="ja-index__p ja-sgroup__p"><?php echo esc_html( jikai_audio_t( 'sh_g4_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:pattern {"slug":"jikai-audio/inner-cta"} /-->
