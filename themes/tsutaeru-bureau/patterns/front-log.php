<?php
/**
 * Title: Home: how we write beside the scrolling brief log
 * Slug: tsutaeru-bureau/front-log
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Stone row of two equal panels: the How we write panel with a flush photo, and a fixed-height white brief log with red chips and an outlined pill scrollbar.
 */
?>
<!-- wp:group {"className":"tb-logrow","tagName":"section","align":"full","anchor":"log","layout":{"type":"default"}} -->
<section id="log" class="wp-block-group alignfull tb-logrow">
<!-- wp:group {"className":"tb-logrow__in tb-in","layout":{"type":"default"}} -->
<div class="wp-block-group tb-logrow__in tb-in">
<!-- wp:group {"className":"tb-how","layout":{"type":"default"}} -->
<div class="wp-block-group tb-how">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tb-how__img"} -->
<figure class="wp-block-image size-full tb-how__img"><img src="<?php echo tsutaeru_bureau_img( 'h14-desk.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h14' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"tb-how__body","layout":{"type":"default"}} -->
<div class="wp-block-group tb-how__body">
<!-- wp:heading {"level":2,"className":"tb-how__h"} -->
<h2 class="wp-block-heading tb-how__h"><?php echo esc_html( tsutaeru_bureau_t( 'hw_label' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule tb-rule--red"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule tb-rule--red"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-how__p"} -->
<p class="tb-how__p"><?php echo esc_html( tsutaeru_bureau_t( 'hw_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-how__p"} -->
<p class="tb-how__p"><?php echo esc_html( tsutaeru_bureau_t( 'hw_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-how__p"} -->
<p class="tb-how__p"><?php echo esc_html( tsutaeru_bureau_t( 'hw_p3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-how__names"} -->
<p class="tb-how__names"><?php echo esc_html( tsutaeru_bureau_t( 'hw_names' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-textlink"} -->
<p class="tb-textlink"><a href="<?php echo tsutaeru_bureau_url( '/studio/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'hw_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-logpanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-logpanel">
<!-- wp:html -->
<div class="tb-logpanel__head"><h2 class="tb-logpanel__h"><?php echo esc_html( tsutaeru_bureau_t( 'log_h' ) ); ?></h2><a class="tb-logpanel__all" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log_all' ) ); ?></a></div><ul class="tb-log__list" tabindex="0" aria-label="<?php echo tsutaeru_bureau_a( 'log_aria' ); ?>"><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log1_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log1_d' ) ); ?></span></div><a class="tb-log__title" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log1_t' ) ); ?></a></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log2_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log2_d' ) ); ?></span></div><a class="tb-log__title" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log2_t' ) ); ?></a></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log3_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log3_d' ) ); ?></span></div><a class="tb-log__title" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log3_t' ) ); ?></a></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log4_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log4_d' ) ); ?></span></div><a class="tb-log__title" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log4_t' ) ); ?></a></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log5_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log5_d' ) ); ?></span></div><a class="tb-log__title" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log5_t' ) ); ?></a></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log6_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log6_d' ) ); ?></span></div><a class="tb-log__title" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log6_t' ) ); ?></a></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log7_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log7_d' ) ); ?></span></div><a class="tb-log__title" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log7_t' ) ); ?></a></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'log8_c' ) ); ?></span><span class="tb-log__date"><?php echo esc_html( tsutaeru_bureau_t( 'log8_d' ) ); ?></span></div><a class="tb-log__title" href="<?php echo tsutaeru_bureau_url( '/notes/' ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'log8_t' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
