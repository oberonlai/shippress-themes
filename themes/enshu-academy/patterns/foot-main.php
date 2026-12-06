<?php
/**
 * Title: Footer
 * Slug: enshu-academy/foot-main
 * Categories: enshu-academy
 * Keywords: incident response, tabletop, fintech, course
 * Viewport Width: 1440
 * Inserter: no
 * Description: Ink footer on the faint grid: wordmark and address, hours, page links and contact, with a notice line.
 */
?>
<!-- wp:html -->
<nav class="ea-rail" aria-label="<?php echo esc_attr( enshu_academy_t( 'rail_label' ) ); ?>"><ol class="ea-rail__list"><li><a class="ea-rail__n" href="<?php echo enshu_academy_url( '/' ); ?>">00</a></li><li><a class="ea-rail__n" href="<?php echo enshu_academy_url( '/#drill-day' ); ?>">01</a></li><li><a class="ea-rail__n" href="<?php echo enshu_academy_url( '/#scenarios' ); ?>">02</a></li><li><a class="ea-rail__n" href="<?php echo enshu_academy_url( '/#cohorts' ); ?>">03</a></li><li><a class="ea-rail__n" href="<?php echo enshu_academy_url( '/#facilitators' ); ?>">04</a></li><li><a class="ea-rail__n" href="<?php echo enshu_academy_url( '/#private' ); ?>">05</a></li><li><a class="ea-rail__n" href="<?php echo enshu_academy_url( '/#journal' ); ?>">06</a></li></ol><span class="ea-rail__scroll" aria-hidden="true"><?php echo esc_html( enshu_academy_t( 'rail_scroll' ) ); ?></span></nav>
<!-- /wp:html -->

<!-- wp:group {"align":"full","className":"ea-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ea-footer"><!-- wp:group {"className":"ea-fcols","layout":{"type":"default"}} -->
<div class="wp-block-group ea-fcols"><!-- wp:group {"className":"ea-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group ea-fcol"><!-- wp:paragraph {"className":"ea-fmark"} -->
<p class="ea-fmark"><span class="ea-wm1">Enshu</span> <span class="ea-wm2">Academy</span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-fline"} -->
<p class="ea-fline"><?php echo esc_html( enshu_academy_t( 'f_tag' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-fline"} -->
<p class="ea-fline"><?php echo esc_html( enshu_academy_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group ea-fcol"><!-- wp:paragraph {"className":"ea-flabel"} -->
<p class="ea-flabel"><?php echo esc_html( enshu_academy_t( 'f_hours_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-fline"} -->
<p class="ea-fline"><?php echo esc_html( enshu_academy_t( 'f_h1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-fline"} -->
<p class="ea-fline"><?php echo esc_html( enshu_academy_t( 'f_h2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-fline"} -->
<p class="ea-fline"><?php echo esc_html( enshu_academy_t( 'f_h3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group ea-fcol"><!-- wp:paragraph {"className":"ea-flabel"} -->
<p class="ea-flabel"><?php echo esc_html( enshu_academy_t( 'f_links_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-flink"} -->
<p class="ea-flink"><a href="<?php echo enshu_academy_url( '/stories/' ); ?>"><?php echo esc_html( enshu_academy_t( 'f_l_stories' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-flink"} -->
<p class="ea-flink"><a href="<?php echo enshu_academy_url( '/journal/' ); ?>"><?php echo esc_html( enshu_academy_t( 'f_l_journal' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-flink"} -->
<p class="ea-flink"><a href="<?php echo enshu_academy_url( '/newsletter/' ); ?>"><?php echo esc_html( enshu_academy_t( 'f_l_news' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-flink"} -->
<p class="ea-flink"><a href="<?php echo enshu_academy_url( '/reserve/' ); ?>"><?php echo esc_html( enshu_academy_t( 'f_l_reserve' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-flink"} -->
<p class="ea-flink"><a href="<?php echo enshu_academy_url( '/about/' ); ?>"><?php echo esc_html( enshu_academy_t( 'f_l_about' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group ea-fcol"><!-- wp:paragraph {"className":"ea-flabel"} -->
<p class="ea-flabel"><?php echo esc_html( enshu_academy_t( 'f_contact_l' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-fline"} -->
<p class="ea-fline"><?php echo esc_html( enshu_academy_t( 'f_phone' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-fline"} -->
<p class="ea-fline"><a href="mailto:hello@enshu-academy.example">hello@enshu-academy.example</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ea-fline"} -->
<p class="ea-fline"><?php echo esc_html( enshu_academy_t( 'f_dir' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ea-legal"} -->
<p class="ea-legal"><?php echo esc_html( enshu_academy_t( 'legal' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
