<?php
/**
 * Title: Page: Thank you
 * Slug: tsutaeru-bureau/page-thanks
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Ink opener, a white panel with what happens to the brief and a back button, beside the six-line brief log.
 */
?>
<!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":1,"className":"tb-opener__t"} -->
<h1 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'th_open_t' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'th_open_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-cols","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cols">
<!-- wp:group {"className":"tb-panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel">
<!-- wp:heading {"level":2,"className":"tb-panel__h"} -->
<h2 class="wp-block-heading tb-panel__h"><?php echo esc_html( tsutaeru_bureau_t( 'th_h1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'th_p1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'th_p1_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"tb-panel__h tb-panel__h--2"} -->
<h2 class="wp-block-heading tb-panel__h tb-panel__h--2"><?php echo esc_html( tsutaeru_bureau_t( 'th_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'th_p2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'th_p2_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--lg"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--lg"><a class="wp-block-button__link wp-element-button" href="<?php echo tsutaeru_bureau_url( '/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'th_back' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-logpanel tb-logpanel--solo tb-logpanel--thanks","layout":{"type":"default"}} -->
<div class="wp-block-group tb-logpanel tb-logpanel--solo tb-logpanel--thanks">
<!-- wp:html -->
<div class="tb-logpanel__head"><h2 class="tb-logpanel__h"><?php echo esc_html( tsutaeru_bureau_t( 'log_h' ) ); ?></h2></div><ul class="tb-log__list" tabindex="0" aria-label="<?php echo tsutaeru_bureau_a( 'th_log_aria' ); ?>"><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log1_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log1_d' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'log1_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log2_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log2_d' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'log2_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log3_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log3_d' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'log3_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log4_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log4_d' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'log4_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log5_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log5_d' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'log5_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log6_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log6_d' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'log6_t' ) ); ?></span></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
