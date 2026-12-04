<?php
/**
 * Title: Page: People
 * Slug: jikai-audio/page-people
 * Categories: jikai-audio
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: People inner page: inner head, then a dark band with a rail of the four teams beside seven named people, each with a role, what they do on a season and the weeks they lead.
 */
?>
<!-- wp:group {"align":"full","className":"ja-ihead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ja-ihead"><!-- wp:group {"className":"ja-ihead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ja-ihead__fig"} -->
<figure class="wp-block-image size-full ja-ihead__fig"><img src="<?php echo jikai_audio_img( 'p16.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__row","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__row"><!-- wp:group {"className":"ja-ihead__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__panel"><!-- wp:paragraph {"className":"ja-ihead__eyebrow"} -->
<p class="ja-ihead__eyebrow"><?php echo esc_html( jikai_audio_t( 'nav_people' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ja-ihead__h1"} -->
<h1 class="wp-block-heading ja-ihead__h1"><span class="ja-l1"><?php echo esc_html( jikai_audio_t( 'pe_h_a' ) ); ?></span> <span class="ja-l2"><?php echo esc_html( jikai_audio_t( 'pe_h_b' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-ihead__lede"} -->
<p class="ja-ihead__lede"><?php echo esc_html( jikai_audio_t( 'pe_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-ihead__bar","layout":{"type":"default"}} -->
<div class="wp-block-group ja-ihead__bar"><!-- wp:html -->
<div class="ja-rings ja-rings--ih"><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'pe_r1_l' ) ); ?></p><p class="ja-ring__n sp-count">7</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'pe_r1_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'pe_r2_l' ) ); ?></p><p class="ja-ring__n sp-count">2017</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'pe_r2_u' ) ); ?></p></div><div class="ja-ring"><svg class="ja-ring__svg" viewBox="0 0 124 124" aria-hidden="true" focusable="false"><circle class="ja-ring__tick" cx="62" cy="62" r="58"/><circle class="ja-ring__trace" cx="62" cy="62" r="52"/></svg><p class="ja-ring__l"><?php echo esc_html( jikai_audio_t( 'pe_r3_l' ) ); ?></p><p class="ja-ring__n sp-count">412</p><p class="ja-ring__u"><?php echo esc_html( jikai_audio_t( 'pe_r3_u' ) ); ?></p></div></div><p class="ja-ihead__note"><?php echo esc_html( jikai_audio_t( 'pe_note' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ja-sec ja-sec--index ja-sec--people","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ja-sec ja-sec--index ja-sec--people"><!-- wp:group {"className":"ja-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ja-wrap"><!-- wp:group {"className":"ja-index","layout":{"type":"default"}} -->
<div class="wp-block-group ja-index"><!-- wp:html -->
<nav class="ja-rail" aria-label="<?php echo jikai_audio_a( 'pe_rail_a' ); ?>"><p class="ja-rail__label"><?php echo esc_html( jikai_audio_t( 'pe_rail_l' ) ); ?></p><ul class="ja-rail__list"><li class="is-active"><a href="<?php echo jikai_audio_url( '/people/#producers' ); ?>" aria-current="true"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'all' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'pe_t1' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/people/#engineers' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'field' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'pe_t2' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/people/#editors' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'narrative' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'pe_t3' ) ); ?></span></a></li><li><a href="<?php echo jikai_audio_url( '/people/#client-desk' ); ?>"><span class="ja-rail__ico"><?php echo jikai_audio_icon( 'roundtable' ); ?></span><span><?php echo esc_html( jikai_audio_t( 'pe_t4' ) ); ?></span></a></li></ul></nav>
<!-- /wp:html --><!-- wp:group {"className":"ja-index__main","layout":{"type":"default"}} -->
<div class="wp-block-group ja-index__main"><!-- wp:group {"className":"ja-sgroup ja-sgroup--people","anchor":"producers","layout":{"type":"default"}} -->
<div id="producers" class="wp-block-group ja-sgroup ja-sgroup--people"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark ja-h2--sm"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark ja-h2--sm"><?php echo esc_html( jikai_audio_t( 'pe_t1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ja-person","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person"><!-- wp:group {"className":"ja-person__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person__tx"><!-- wp:heading {"level":3,"className":"ja-person__n"} -->
<h3 class="wp-block-heading ja-person__n"><?php echo esc_html( jikai_audio_t( 'pe_n1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-person__r"} -->
<p class="ja-person__r"><?php echo esc_html( jikai_audio_t( 'pe_r1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-person__p"} -->
<p class="ja-index__p ja-person__p"><?php echo esc_html( jikai_audio_t( 'pe_p1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-person__w"} -->
<p class="ja-person__w"><span><?php echo esc_html( jikai_audio_t( 'pe_on' ) ); ?></span> <?php echo esc_html( jikai_audio_t( 'pe_w1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-person","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person"><!-- wp:group {"className":"ja-person__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person__tx"><!-- wp:heading {"level":3,"className":"ja-person__n"} -->
<h3 class="wp-block-heading ja-person__n"><?php echo esc_html( jikai_audio_t( 'pe_n2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-person__r"} -->
<p class="ja-person__r"><?php echo esc_html( jikai_audio_t( 'pe_r2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-person__p"} -->
<p class="ja-index__p ja-person__p"><?php echo esc_html( jikai_audio_t( 'pe_p2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-person__w"} -->
<p class="ja-person__w"><span><?php echo esc_html( jikai_audio_t( 'pe_on' ) ); ?></span> <?php echo esc_html( jikai_audio_t( 'pe_w2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-sgroup ja-sgroup--people","anchor":"engineers","layout":{"type":"default"}} -->
<div id="engineers" class="wp-block-group ja-sgroup ja-sgroup--people"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark ja-h2--sm"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark ja-h2--sm"><?php echo esc_html( jikai_audio_t( 'pe_t2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ja-person","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person"><!-- wp:group {"className":"ja-person__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person__tx"><!-- wp:heading {"level":3,"className":"ja-person__n"} -->
<h3 class="wp-block-heading ja-person__n"><?php echo esc_html( jikai_audio_t( 'pe_n3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-person__r"} -->
<p class="ja-person__r"><?php echo esc_html( jikai_audio_t( 'pe_r3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-person__p"} -->
<p class="ja-index__p ja-person__p"><?php echo esc_html( jikai_audio_t( 'pe_p3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-person__w"} -->
<p class="ja-person__w"><span><?php echo esc_html( jikai_audio_t( 'pe_on' ) ); ?></span> <?php echo esc_html( jikai_audio_t( 'pe_w3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-person ja-person--ph","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person ja-person--ph"><!-- wp:group {"className":"ja-person__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person__tx"><!-- wp:heading {"level":3,"className":"ja-person__n"} -->
<h3 class="wp-block-heading ja-person__n"><?php echo esc_html( jikai_audio_t( 'pe_n4' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-person__r"} -->
<p class="ja-person__r"><?php echo esc_html( jikai_audio_t( 'pe_r4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-person__p"} -->
<p class="ja-index__p ja-person__p"><?php echo esc_html( jikai_audio_t( 'pe_p4_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-person__w"} -->
<p class="ja-person__w"><span><?php echo esc_html( jikai_audio_t( 'pe_on' ) ); ?></span> <?php echo esc_html( jikai_audio_t( 'pe_w4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="ja-person__fig"><img src="<?php echo jikai_audio_img( 'p11.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p11' ); ?>" width="1200" height="612" loading="eager"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-sgroup ja-sgroup--people","anchor":"editors","layout":{"type":"default"}} -->
<div id="editors" class="wp-block-group ja-sgroup ja-sgroup--people"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark ja-h2--sm"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark ja-h2--sm"><?php echo esc_html( jikai_audio_t( 'pe_t3' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ja-person ja-person--ph","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person ja-person--ph"><!-- wp:group {"className":"ja-person__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person__tx"><!-- wp:heading {"level":3,"className":"ja-person__n"} -->
<h3 class="wp-block-heading ja-person__n"><?php echo esc_html( jikai_audio_t( 'pe_n5' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-person__r"} -->
<p class="ja-person__r"><?php echo esc_html( jikai_audio_t( 'pe_r5' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-person__p"} -->
<p class="ja-index__p ja-person__p"><?php echo esc_html( jikai_audio_t( 'pe_p5_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-person__w"} -->
<p class="ja-person__w"><span><?php echo esc_html( jikai_audio_t( 'pe_on' ) ); ?></span> <?php echo esc_html( jikai_audio_t( 'pe_w5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="ja-person__fig"><img src="<?php echo jikai_audio_img( 'p10.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p10' ); ?>" width="1200" height="612" loading="eager"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-person","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person"><!-- wp:group {"className":"ja-person__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person__tx"><!-- wp:heading {"level":3,"className":"ja-person__n"} -->
<h3 class="wp-block-heading ja-person__n"><?php echo esc_html( jikai_audio_t( 'pe_n6' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-person__r"} -->
<p class="ja-person__r"><?php echo esc_html( jikai_audio_t( 'pe_r6' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-person__p"} -->
<p class="ja-index__p ja-person__p"><?php echo esc_html( jikai_audio_t( 'pe_p6_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-person__w"} -->
<p class="ja-person__w"><span><?php echo esc_html( jikai_audio_t( 'pe_on' ) ); ?></span> <?php echo esc_html( jikai_audio_t( 'pe_w6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ja-sgroup ja-sgroup--people","anchor":"client-desk","layout":{"type":"default"}} -->
<div id="client-desk" class="wp-block-group ja-sgroup ja-sgroup--people"><!-- wp:heading {"level":2,"className":"ja-h2 ja-h2--dark ja-h2--sm"} -->
<h2 class="wp-block-heading ja-h2 ja-h2--dark ja-h2--sm"><?php echo esc_html( jikai_audio_t( 'pe_t4' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ja-person ja-person--ph","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person ja-person--ph"><!-- wp:group {"className":"ja-person__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ja-person__tx"><!-- wp:heading {"level":3,"className":"ja-person__n"} -->
<h3 class="wp-block-heading ja-person__n"><?php echo esc_html( jikai_audio_t( 'pe_n7' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ja-person__r"} -->
<p class="ja-person__r"><?php echo esc_html( jikai_audio_t( 'pe_r7' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-index__p ja-person__p"} -->
<p class="ja-index__p ja-person__p"><?php echo esc_html( jikai_audio_t( 'pe_p7_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ja-person__w"} -->
<p class="ja-person__w"><span><?php echo esc_html( jikai_audio_t( 'pe_on' ) ); ?></span> <?php echo esc_html( jikai_audio_t( 'pe_w7' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="ja-person__fig"><img src="<?php echo jikai_audio_img( 'p14.webp' ); ?>" alt="<?php echo jikai_audio_a( 'alt_p14' ); ?>" width="1200" height="612" loading="eager"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:pattern {"slug":"jikai-audio/inner-cta"} /-->
