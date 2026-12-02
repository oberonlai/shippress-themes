<?php
/**
 * Title: Home: fee table
 * Slug: miru-academy/front-fees
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Home: fee table
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mi-sec mi-feesec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mi-sec mi-feesec"><!-- wp:group {"className":"mi-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group mi-wrap"><!-- wp:group {"className":"mi-intro","layout":{"type":"default"}} -->
<div class="wp-block-group mi-intro"><!-- wp:group {"className":"mi-intro__l","layout":{"type":"default"}} -->
<div class="wp-block-group mi-intro__l"><!-- wp:heading {"className":"mi-h2"} -->
<h2 class="wp-block-heading mi-h2"><?php echo esc_html( miru_academy_t( 'fees_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'fees_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"mi-intro__r","layout":{"type":"default"}} -->
<div class="wp-block-group mi-intro__r"><!-- wp:paragraph {"className":"mi-body"} -->
<p class="mi-body"><?php echo esc_html( miru_academy_t( 'fees_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:table {"className":"mi-fees","hasFixedLayout":true} -->
<figure class="wp-block-table mi-fees"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( miru_academy_t( 'fees_th1' ) ); ?></th><th><?php echo esc_html( miru_academy_t( 'fees_th2' ) ); ?></th><th><?php echo esc_html( miru_academy_t( 'fees_th3' ) ); ?></th></tr></thead><tbody><tr><td class="mi-fees__n"><?php echo esc_html( miru_academy_t( 'fee1_n' ) ); ?></td><td class="mi-fees__d"><?php echo esc_html( miru_academy_t( 'fee1_d' ) ); ?></td><td class="mi-fees__p"><?php echo esc_html( miru_academy_t( 'fee1_p' ) ); ?></td></tr><tr><td class="mi-fees__n"><?php echo esc_html( miru_academy_t( 'fee2_n' ) ); ?></td><td class="mi-fees__d"><?php echo esc_html( miru_academy_t( 'fee2_d' ) ); ?></td><td class="mi-fees__p"><?php echo esc_html( miru_academy_t( 'fee2_p' ) ); ?></td></tr><tr><td class="mi-fees__n"><?php echo esc_html( miru_academy_t( 'fee3_n' ) ); ?></td><td class="mi-fees__d"><?php echo esc_html( miru_academy_t( 'fee3_d' ) ); ?></td><td class="mi-fees__p"><?php echo esc_html( miru_academy_t( 'fee3_p' ) ); ?></td></tr><tr><td class="mi-fees__n"><?php echo esc_html( miru_academy_t( 'fee4_n' ) ); ?></td><td class="mi-fees__d"><?php echo esc_html( miru_academy_t( 'fee4_d' ) ); ?></td><td class="mi-fees__p"><?php echo esc_html( miru_academy_t( 'fee4_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph {"className":"mi-textlink mi-textlink--big"} -->
<p class="mi-textlink mi-textlink--big"><a href="<?php echo miru_academy_url( '/fees/' ); ?>"><?php echo esc_html( miru_academy_t( 'fees_cta' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
