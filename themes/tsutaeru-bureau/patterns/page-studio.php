<?php
/**
 * Title: Page: Studio
 * Slug: tsutaeru-bureau/page-studio
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Vermilion question head beside a parallax photo, ink opener, story panel beside facts, people rows and a tile row.
 */
?>
<!-- wp:group {"className":"tb-head","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-head">
<!-- wp:group {"className":"tb-head__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-head__panel">
<!-- wp:heading {"level":1,"className":"tb-h1 tb-h1--head"} -->
<h1 class="wp-block-heading tb-h1 tb-h1--head"><?php echo esc_html( tsutaeru_bureau_t( 'st_q1' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'st_q2' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'st_q3' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-tagline"} -->
<p class="tb-tagline"><?php echo esc_html( tsutaeru_bureau_t( 'st_tag' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-head__ph sp-parallax tb-par-8","layout":{"type":"default"}} -->
<div class="wp-block-group tb-head__ph sp-parallax tb-par-8">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tsutaeru_bureau_img( 'h15-team.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h15' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":2,"className":"tb-opener__t"} -->
<h2 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'st_open_t' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'st_open_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-split","layout":{"type":"default"}} -->
<div class="wp-block-group tb-split">
<!-- wp:group {"className":"tb-panel tb-story","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-story">
<!-- wp:group {"className":"tb-story__sec","layout":{"type":"default"}} -->
<div class="wp-block-group tb-story__sec">
<!-- wp:heading {"level":3,"className":"tb-story__h"} -->
<h3 class="wp-block-heading tb-story__h"><?php echo esc_html( tsutaeru_bureau_t( 'st_h1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'st_b1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'st_b1_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-story__sec","layout":{"type":"default"}} -->
<div class="wp-block-group tb-story__sec">
<!-- wp:heading {"level":3,"className":"tb-story__h"} -->
<h3 class="wp-block-heading tb-story__h"><?php echo esc_html( tsutaeru_bureau_t( 'st_h2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'st_b2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'st_b2_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-story__sec","layout":{"type":"default"}} -->
<div class="wp-block-group tb-story__sec">
<!-- wp:heading {"level":3,"className":"tb-story__h"} -->
<h3 class="wp-block-heading tb-story__h"><?php echo esc_html( tsutaeru_bureau_t( 'st_h3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'st_b3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'st_b3_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-story__sec","layout":{"type":"default"}} -->
<div class="wp-block-group tb-story__sec">
<!-- wp:heading {"level":3,"className":"tb-story__h"} -->
<h3 class="wp-block-heading tb-story__h"><?php echo esc_html( tsutaeru_bureau_t( 'st_h4' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'st_b4_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'st_b4_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-panel tb-facts__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-facts__panel">
<!-- wp:heading {"level":3,"className":"tb-story__h"} -->
<h3 class="wp-block-heading tb-story__h"><?php echo esc_html( tsutaeru_bureau_t( 'st_facts_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:html -->
<dl class="tb-facts"><div class="tb-facts__r"><dt><?php echo esc_html( tsutaeru_bureau_t( 'st_fk1' ) ); ?></dt><dd><?php echo esc_html( tsutaeru_bureau_t( 'st_fv1' ) ); ?></dd></div><div class="tb-facts__r"><dt><?php echo esc_html( tsutaeru_bureau_t( 'st_fk2' ) ); ?></dt><dd><?php echo esc_html( tsutaeru_bureau_t( 'st_fv2' ) ); ?></dd></div><div class="tb-facts__r"><dt><?php echo esc_html( tsutaeru_bureau_t( 'st_fk3' ) ); ?></dt><dd><?php echo esc_html( tsutaeru_bureau_t( 'st_fv3' ) ); ?></dd></div><div class="tb-facts__r"><dt><?php echo esc_html( tsutaeru_bureau_t( 'st_fk4' ) ); ?></dt><dd><?php echo esc_html( tsutaeru_bureau_t( 'st_fv4' ) ); ?></dd></div><div class="tb-facts__r"><dt><?php echo esc_html( tsutaeru_bureau_t( 'st_fk5' ) ); ?></dt><dd><?php echo esc_html( tsutaeru_bureau_t( 'st_fv5' ) ); ?></dd></div><div class="tb-facts__r"><dt><?php echo esc_html( tsutaeru_bureau_t( 'st_fk6' ) ); ?></dt><dd><?php echo esc_html( tsutaeru_bureau_t( 'st_fv6' ) ); ?></dd></div></dl>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"tb-story__h tb-story__h--2"} -->
<h3 class="wp-block-heading tb-story__h tb-story__h--2"><?php echo esc_html( tsutaeru_bureau_t( 'st_hours_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p tb-panel__p--s"} -->
<p class="tb-panel__p tb-panel__p--s"><?php echo esc_html( tsutaeru_bureau_t( 'st_hours_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p tb-panel__p--s"} -->
<p class="tb-panel__p tb-panel__p--s"><?php echo esc_html( tsutaeru_bureau_t( 'st_hours_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-panel tb-people","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-people">
<!-- wp:heading {"level":2,"className":"tb-people__h"} -->
<h2 class="wp-block-heading tb-people__h"><?php echo esc_html( tsutaeru_bureau_t( 'st_people_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule tb-rule--red"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule tb-rule--red"/>
<!-- /wp:separator --><!-- wp:html -->
<ul class="tb-prows"><li class="tb-prow"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pp1_c' ) ); ?></span><span class="tb-prow__n"><strong><?php echo esc_html( tsutaeru_bureau_t( 'pp1_n' ) ); ?></strong><span class="tb-prow__r"><?php echo esc_html( tsutaeru_bureau_t( 'pp1_r' ) ); ?></span></span><span class="tb-prow__o"><?php echo esc_html( tsutaeru_bureau_t( 'pp1_o' ) ); ?></span></li><li class="tb-prow"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pp2_c' ) ); ?></span><span class="tb-prow__n"><strong><?php echo esc_html( tsutaeru_bureau_t( 'pp2_n' ) ); ?></strong><span class="tb-prow__r"><?php echo esc_html( tsutaeru_bureau_t( 'pp2_r' ) ); ?></span></span><span class="tb-prow__o"><?php echo esc_html( tsutaeru_bureau_t( 'pp2_o' ) ); ?></span></li><li class="tb-prow"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pp3_c' ) ); ?></span><span class="tb-prow__n"><strong><?php echo esc_html( tsutaeru_bureau_t( 'pp3_n' ) ); ?></strong><span class="tb-prow__r"><?php echo esc_html( tsutaeru_bureau_t( 'pp3_r' ) ); ?></span></span><span class="tb-prow__o"><?php echo esc_html( tsutaeru_bureau_t( 'pp3_o' ) ); ?></span></li><li class="tb-prow"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pp4_c' ) ); ?></span><span class="tb-prow__n"><strong><?php echo esc_html( tsutaeru_bureau_t( 'pp4_n' ) ); ?></strong><span class="tb-prow__r"><?php echo esc_html( tsutaeru_bureau_t( 'pp4_r' ) ); ?></span></span><span class="tb-prow__o"><?php echo esc_html( tsutaeru_bureau_t( 'pp4_o' ) ); ?></span></li><li class="tb-prow"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pp5_c' ) ); ?></span><span class="tb-prow__n"><strong><?php echo esc_html( tsutaeru_bureau_t( 'pp5_n' ) ); ?></strong><span class="tb-prow__r"><?php echo esc_html( tsutaeru_bureau_t( 'pp5_r' ) ); ?></span></span><span class="tb-prow__o"><?php echo esc_html( tsutaeru_bureau_t( 'pp5_o' ) ); ?></span></li><li class="tb-prow"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pp6_c' ) ); ?></span><span class="tb-prow__n"><strong><?php echo esc_html( tsutaeru_bureau_t( 'pp6_n' ) ); ?></strong><span class="tb-prow__r"><?php echo esc_html( tsutaeru_bureau_t( 'pp6_r' ) ); ?></span></span><span class="tb-prow__o"><?php echo esc_html( tsutaeru_bureau_t( 'pp6_o' ) ); ?></span></li><li class="tb-prow"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pp7_c' ) ); ?></span><span class="tb-prow__n"><strong><?php echo esc_html( tsutaeru_bureau_t( 'pp7_n' ) ); ?></strong><span class="tb-prow__r"><?php echo esc_html( tsutaeru_bureau_t( 'pp7_r' ) ); ?></span></span><span class="tb-prow__o"><?php echo esc_html( tsutaeru_bureau_t( 'pp7_o' ) ); ?></span></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"tb-lede tb-lede--l"} -->
<p class="tb-lede tb-lede--l"><?php echo esc_html( tsutaeru_bureau_t( 'st_where' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"tb-wall sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group tb-wall sp-stagger">
<!-- wp:group {"className":"tb-tile tb-tile--ink sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tb-tile tb-tile--ink sp-reveal sp-reveal--up">
<!-- wp:group {"className":"tb-tile__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-tile__body">
<!-- wp:paragraph {"className":"tb-tile__c"} -->
<p class="tb-tile__c"><?php echo esc_html( tsutaeru_bureau_t( 'pf_work_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"tb-tile__t tb-tile__t--sm"} -->
<h3 class="wp-block-heading tb-tile__t tb-tile__t--sm"><?php echo esc_html( tsutaeru_bureau_t( 'pf_work_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--white tb-btn--tile"} -->
<div class="wp-block-button tb-btn tb-btn--white tb-btn--tile"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/work/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'pf_work_b' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-pair","layout":{"type":"default"}} -->
<div class="wp-block-group tb-pair">
<!-- wp:group {"className":"tb-tile tb-tile--half sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group tb-tile tb-tile--half sp-reveal sp-reveal--up">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tb-tile__img"} -->
<figure class="wp-block-image size-full tb-tile__img"><img src="<?php echo tsutaeru_bureau_img( 'h12-studio.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h12' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-tile__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-tile__body">
<!-- wp:heading {"level":3,"className":"tb-tile__t tb-tile__t--sm"} -->
<h3 class="wp-block-heading tb-tile__t tb-tile__t--sm"><?php echo esc_html( tsutaeru_bureau_t( 'st_tile_t' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--tile"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--tile"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/ninety-days/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'st_tile_b' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-empty","layout":{"type":"default"}} -->
<div class="wp-block-group tb-empty" aria-hidden="true"></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-cta","tagName":"section","align":"full","anchor":"brief","layout":{"type":"default"}} -->
<section id="brief" class="wp-block-group alignfull tb-cta">
<!-- wp:group {"className":"tb-cta__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__in tb-in">
<!-- wp:group {"className":"tb-cta__l","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__l">
<!-- wp:heading {"level":2,"className":"tb-h1 tb-h1--cta"} -->
<h2 class="wp-block-heading tb-h1 tb-h1--cta"><?php echo esc_html( tsutaeru_bureau_t( 'cb_l1' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'cb_l2' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'cb_l3' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule"/>
<!-- /wp:separator --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-cta__r","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cta__r">
<!-- wp:paragraph {"className":"tb-cta__p"} -->
<p class="tb-cta__p"><?php echo esc_html( tsutaeru_bureau_t( 'cb_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--lg"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--lg"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/send-a-brief/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"tb-cta__small"} -->
<p class="tb-cta__small"><?php echo esc_html( tsutaeru_bureau_t( 'cb_small' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
