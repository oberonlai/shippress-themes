<?php
/**
 * Title: Page: about
 * Slug: moji-foundry/page-about
 * Categories: moji-foundry
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: T2 banner head, since-2014 opener with stats row, studio narrative with photo, people hairline rows, hours and address.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-phead mj-phead--banner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-phead mj-phead--banner"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:cover {"url":"<?php echo moji_foundry_img( 'p15.webp' ); ?>","alt":"<?php echo moji_foundry_a( 'alt_p15' ); ?>","dimRatio":40,"overlayColor":"ink","focalPoint":{"x":0.5,"y":0.5},"className":"mj-banner mj-banner--head sp-parallax"} -->
<div class="wp-block-cover mj-banner mj-banner--head sp-parallax"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-40 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo moji_foundry_a( 'alt_p15' ); ?>" src="<?php echo moji_foundry_img( 'p15.webp' ); ?>" style="object-position:50% 50%" data-object-fit="cover" data-object-position="50% 50%"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"mj-banner__in","layout":{"type":"default"}} -->
<div class="wp-block-group mj-banner__in"><!-- wp:heading {"level":1,"className":"mj-banner__name"} -->
<h1 class="wp-block-heading mj-banner__name"><span class="mj-w-l"><?php echo esc_html( moji_foundry_t( 'ab_h_l' ) ); ?></span> <span class="mj-w-b"><?php echo esc_html( moji_foundry_t( 'ab_h_b' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--about1","anchor":"since","layout":{"type":"default"}} -->
<section id="since" class="wp-block-group alignfull mj-sec mj-sec--about1"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:paragraph {"className":"mj-intro"} -->
<p class="mj-intro"><?php echo esc_html( moji_foundry_t( 'ab_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'ab_op1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_s1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_s1_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_s1_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="mj-stats mj-stats--page"><div class="mj-stat"><p class="mj-stat__n sp-count">14</p><p class="mj-stat__l"><?php echo esc_html( moji_foundry_t( 'stat_1' ) ); ?></p></div><div class="mj-stat"><p class="mj-stat__n sp-count">612</p><p class="mj-stat__l"><?php echo esc_html( moji_foundry_t( 'stat_2' ) ); ?></p></div><div class="mj-stat"><p class="mj-stat__n">4</p><p class="mj-stat__l"><?php echo esc_html( moji_foundry_t( 'stat_3' ) ); ?></p></div><div class="mj-stat"><p class="mj-stat__n">2014</p><p class="mj-stat__l"><?php echo esc_html( moji_foundry_t( 'stat_4' ) ); ?></p></div></div>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--about2","anchor":"studio","layout":{"type":"default"}} -->
<section id="studio" class="wp-block-group alignfull mj-sec mj-sec--about2"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'ab_op2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-studio","layout":{"type":"default"}} -->
<div class="wp-block-group mj-studio"><!-- wp:group {"className":"mj-studio__text","layout":{"type":"default"}} -->
<div class="wp-block-group mj-studio__text"><!-- wp:paragraph {"className":"mj-studio__p"} -->
<p class="mj-studio__p"><?php echo esc_html( moji_foundry_t( 'ab_st_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-studio__p"} -->
<p class="mj-studio__p"><?php echo esc_html( moji_foundry_t( 'ab_st_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-studio__p"} -->
<p class="mj-studio__p"><?php echo esc_html( moji_foundry_t( 'ab_st_3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="mj-studio__fig"><img src="<?php echo moji_foundry_img( 'p11.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p11' ); ?>" width="1000" height="1250"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--about3","anchor":"people","layout":{"type":"default"}} -->
<section id="people" class="wp-block-group alignfull mj-sec mj-sec--about3"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'ab_op3' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="mj-wide mj-wide--r"><img src="<?php echo moji_foundry_img( 'p16.webp' ); ?>" alt="<?php echo moji_foundry_a( 'alt_p16' ); ?>" width="2000" height="667"/></figure>
<!-- /wp:html --><!-- wp:html -->
<ul class="mj-rows mj-rows--people sp-stagger"><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'pe1_n' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'ab_pe1_r' ) ); ?></span><span class="mj-row__c"><?php echo esc_html( moji_foundry_t( 'ab_pe1_d' ) ); ?></span><span class="mj-row__d"><?php echo esc_html( moji_foundry_t( 'ab_pe1_s' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'pe2_n' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'ab_pe2_r' ) ); ?></span><span class="mj-row__c"><?php echo esc_html( moji_foundry_t( 'ab_pe2_d' ) ); ?></span><span class="mj-row__d"><?php echo esc_html( moji_foundry_t( 'ab_pe2_s' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'pe3_n' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'ab_pe3_r' ) ); ?></span><span class="mj-row__c"><?php echo esc_html( moji_foundry_t( 'ab_pe3_d' ) ); ?></span><span class="mj-row__d"><?php echo esc_html( moji_foundry_t( 'ab_pe3_s' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'pe4_n' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'ab_pe4_r' ) ); ?></span><span class="mj-row__c"><?php echo esc_html( moji_foundry_t( 'ab_pe4_d' ) ); ?></span><span class="mj-row__d"><?php echo esc_html( moji_foundry_t( 'ab_pe4_s' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'pe5_n' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'ab_pe5_r' ) ); ?></span><span class="mj-row__c"><?php echo esc_html( moji_foundry_t( 'ab_pe5_d' ) ); ?></span><span class="mj-row__d"><?php echo esc_html( moji_foundry_t( 'ab_pe5_s' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'pe6_n' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'ab_pe6_r' ) ); ?></span><span class="mj-row__c"><?php echo esc_html( moji_foundry_t( 'ab_pe6_d' ) ); ?></span><span class="mj-row__d"><?php echo esc_html( moji_foundry_t( 'ab_pe6_s' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'pe7_n' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'ab_pe7_r' ) ); ?></span><span class="mj-row__c"><?php echo esc_html( moji_foundry_t( 'ab_pe7_d' ) ); ?></span><span class="mj-row__d"><?php echo esc_html( moji_foundry_t( 'ab_pe7_s' ) ); ?></span></li></ul>
<!-- /wp:html --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_pp_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_pp_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--about4","anchor":"hours","layout":{"type":"default"}} -->
<section id="hours" class="wp-block-group alignfull mj-sec mj-sec--about4"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'ab_op4' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-rows mj-rows--hours"><li class="mj-row"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'hr1_w' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'hr1_t' ) ); ?></span></li><li class="mj-row"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'hr2_w' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'hr2_t' ) ); ?></span></li><li class="mj-row"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'hr3_w' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'hr3_t' ) ); ?></span></li><li class="mj-row"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'hr4_w' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'hr4_t' ) ); ?></span></li></ul>
<!-- /wp:html --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_hr_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_hr_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--about5","anchor":"address","layout":{"type":"default"}} -->
<section id="address" class="wp-block-group alignfull mj-sec mj-sec--about5"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'ab_op5' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"><a href="<?php echo moji_foundry_url( '/contact/' ); ?>"><?php echo esc_html( moji_foundry_t( 'ab_op5l' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_ad_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'ab_ad_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
