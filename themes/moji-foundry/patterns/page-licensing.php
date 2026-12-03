<?php
/**
 * Title: Page: licensing
 * Slug: moji-foundry/page-licensing
 * Categories: moji-foundry
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Head with a full-width parallax photograph, the full-width seven-row price table, four licence cards and plain-word terms rows.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mj-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-phead"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:heading {"level":1,"className":"mj-h1 mj-h1--page"} -->
<h1 class="wp-block-heading mj-h1 mj-h1--page"><?php echo esc_html( moji_foundry_t( 'li_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-lede"} -->
<p class="mj-lede"><?php echo esc_html( moji_foundry_t( 'li_h1_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--photo","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mj-sec mj-sec--photo"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:cover {"url":"<?php echo moji_foundry_img( 'p18.webp' ); ?>","alt":"<?php echo moji_foundry_a( 'alt_p18' ); ?>","dimRatio":30,"overlayColor":"ink","focalPoint":{"x":0.5,"y":0.5},"className":"mj-banner mj-banner--head mj-banner--photo sp-parallax"} -->
<div class="wp-block-cover mj-banner mj-banner--head mj-banner--photo sp-parallax"><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim-30 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo moji_foundry_a( 'alt_p18' ); ?>" src="<?php echo moji_foundry_img( 'p18.webp' ); ?>" style="object-position:50% 50%" data-object-fit="cover" data-object-position="50% 50%"/><div class="wp-block-cover__inner-container"></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--li1","anchor":"prices","layout":{"type":"default"}} -->
<section id="prices" class="wp-block-group alignfull mj-sec mj-sec--li1"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'li_op1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'li_pr_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'li_pr_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="wp-block-table mj-ptable"><table class="has-fixed-layout"><thead><tr><th scope="col"><?php echo esc_html( moji_foundry_t( 'pt_h1' ) ); ?></th><th scope="col"><?php echo esc_html( moji_foundry_t( 'pt_h2' ) ); ?></th><th scope="col"><?php echo esc_html( moji_foundry_t( 'pt_h3' ) ); ?></th></tr></thead><tbody><tr><td class="mj-pt__a"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h1' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt1_a' ) ); ?></td><td class="mj-pt__b"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h2' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt1_b' ) ); ?></td><td class="mj-pt__c"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h3' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt1_c' ) ); ?></td></tr><tr><td class="mj-pt__a"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h1' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt2_a' ) ); ?></td><td class="mj-pt__b"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h2' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt2_b' ) ); ?></td><td class="mj-pt__c"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h3' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt2_c' ) ); ?></td></tr><tr><td class="mj-pt__a"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h1' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt3_a' ) ); ?></td><td class="mj-pt__b"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h2' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt3_b' ) ); ?></td><td class="mj-pt__c"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h3' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt3_c' ) ); ?></td></tr><tr><td class="mj-pt__a"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h1' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt4_a' ) ); ?></td><td class="mj-pt__b"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h2' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt4_b' ) ); ?></td><td class="mj-pt__c"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h3' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt4_c' ) ); ?></td></tr><tr><td class="mj-pt__a"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h1' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt5_a' ) ); ?></td><td class="mj-pt__b"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h2' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt5_b' ) ); ?></td><td class="mj-pt__c"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h3' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt5_c' ) ); ?></td></tr><tr><td class="mj-pt__a"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h1' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt6_a' ) ); ?></td><td class="mj-pt__b"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h2' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt6_b' ) ); ?></td><td class="mj-pt__c"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h3' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt6_c' ) ); ?></td></tr><tr><td class="mj-pt__a"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h1' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt7_a' ) ); ?></td><td class="mj-pt__b"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h2' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt7_b' ) ); ?></td><td class="mj-pt__c"><span class="mj-cell-label"><?php echo esc_html( moji_foundry_t( 'pt_h3' ) ); ?></span><?php echo esc_html( moji_foundry_t( 'pt7_c' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--li2","anchor":"which","layout":{"type":"default"}} -->
<section id="which" class="wp-block-group alignfull mj-sec mj-sec--li2"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'li_op2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-specs mj-specs--lic sp-stagger"><li class="mj-specs__i sp-reveal sp-reveal--up"><div class="mj-spec mj-spec--lic"><span class="mj-pill mj-pill--pale"><?php echo esc_html( moji_foundry_t( 'lic_pill_per' ) ); ?></span><span class="mj-spec__name"><?php echo esc_html( moji_foundry_t( 'l1_n' ) ); ?></span><span class="mj-spec__meta"><?php echo esc_html( moji_foundry_t( 'l1_m' ) ); ?></span><span class="mj-spec__w"><?php echo esc_html( moji_foundry_t( 'l1_w' ) ); ?></span><span class="mj-spec__price"><?php echo esc_html( moji_foundry_t( 'l1_p' ) ); ?></span></div></li><li class="mj-specs__i sp-reveal sp-reveal--up"><div class="mj-spec mj-spec--lic"><span class="mj-spec__name"><?php echo esc_html( moji_foundry_t( 'l2_n' ) ); ?></span><span class="mj-spec__meta"><?php echo esc_html( moji_foundry_t( 'l2_m' ) ); ?></span><span class="mj-spec__w"><?php echo esc_html( moji_foundry_t( 'l2_w' ) ); ?></span><span class="mj-spec__price"><?php echo esc_html( moji_foundry_t( 'l2_p' ) ); ?></span></div></li><li class="mj-specs__i sp-reveal sp-reveal--up"><div class="mj-spec mj-spec--lic"><span class="mj-spec__name"><?php echo esc_html( moji_foundry_t( 'l3_n' ) ); ?></span><span class="mj-spec__meta"><?php echo esc_html( moji_foundry_t( 'l3_m' ) ); ?></span><span class="mj-spec__w"><?php echo esc_html( moji_foundry_t( 'l3_w' ) ); ?></span><span class="mj-spec__price"><?php echo esc_html( moji_foundry_t( 'l3_p' ) ); ?></span></div></li><li class="mj-specs__i sp-reveal sp-reveal--up"><div class="mj-spec mj-spec--lic"><span class="mj-spec__name"><?php echo esc_html( moji_foundry_t( 'l4_n' ) ); ?></span><span class="mj-spec__meta"><?php echo esc_html( moji_foundry_t( 'l4_m' ) ); ?></span><span class="mj-spec__w"><?php echo esc_html( moji_foundry_t( 'l4_w' ) ); ?></span><span class="mj-spec__price"><?php echo esc_html( moji_foundry_t( 'l4_p' ) ); ?></span></div></li></ul>
<!-- /wp:html --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'li_wh_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'li_wh_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"mj-sec mj-sec--li3","anchor":"terms","layout":{"type":"default"}} -->
<section id="terms" class="wp-block-group alignfull mj-sec mj-sec--li3"><!-- wp:group {"className":"mj-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mj-wrap"><!-- wp:group {"className":"mj-opener","layout":{"type":"default"}} -->
<div class="wp-block-group mj-opener"><!-- wp:heading {"level":2,"className":"mj-opener__l"} -->
<h2 class="wp-block-heading mj-opener__l"><?php echo esc_html( moji_foundry_t( 'li_op3' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mj-opener__r"} -->
<p class="mj-opener__r"><a href="<?php echo moji_foundry_url( '/support/' ); ?>"><?php echo esc_html( moji_foundry_t( 'li_op3l' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<ul class="mj-rows mj-rows--terms sp-stagger"><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'li_tm1_l' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'li_tm1_t' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'li_tm2_l' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'li_tm2_t' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'li_tm3_l' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'li_tm3_t' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'li_tm4_l' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'li_tm4_t' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'li_tm5_l' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'li_tm5_t' ) ); ?></span></li><li class="mj-row sp-reveal sp-reveal--up"><span class="mj-row__a"><?php echo esc_html( moji_foundry_t( 'li_tm6_l' ) ); ?></span><span class="mj-row__b"><?php echo esc_html( moji_foundry_t( 'li_tm6_t' ) ); ?></span></li></ul>
<!-- /wp:html --><!-- wp:group {"className":"mj-copy","layout":{"type":"default"}} -->
<div class="wp-block-group mj-copy"><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'li_tm_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mj-copy__p"} -->
<p class="mj-copy__p"><?php echo esc_html( moji_foundry_t( 'li_tm_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
