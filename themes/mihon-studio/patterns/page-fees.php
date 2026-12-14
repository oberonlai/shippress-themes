<?php
/**
 * Title: Page: Fees
 * Slug: mihon-studio/page-fees
 * Categories: mihon-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Grid head, payment tapes, a full-width price table that stacks on phones, payment terms and how a quote is fixed.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mh-sec mh-sec--head","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mh-sec mh-sec--head"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:html -->
<div class="mh-strip"><figure><img src="<?php echo mihon_studio_img( 'img-06.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img06' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-12.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img12' ); ?>" width="1400" height="1050" loading="eager"/></figure><figure><img src="<?php echo mihon_studio_img( 'img-01.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img01' ); ?>" width="1400" height="1050" loading="eager"/></figure></div>
<!-- /wp:html --><!-- wp:group {"className":"mh-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead"><!-- wp:heading {"level":1,"className":"mh-h1 mh-h1--inner","fontSize":"xx-large"} -->
<h1 class="wp-block-heading mh-h1 mh-h1--inner has-xx-large-font-size"><?php echo esc_html( mihon_studio_t( 'pg_fees_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:group {"className":"mh-pagehead__side","layout":{"type":"default"}} -->
<div class="wp-block-group mh-pagehead__side"><!-- wp:paragraph {"className":"mh-index"} -->
<p class="mh-index">04 / 10</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-crumb"} -->
<p class="mh-crumb"><?php echo esc_html( mihon_studio_t( 'crumb_fees' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-lede","fontSize":"lead"} -->
<p class="mh-lede has-lead-font-size"><?php echo esc_html( mihon_studio_t( 'pg_fees_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"align":"full","className":"mh-tapes","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull mh-tapes"><!-- wp:group {"className":"mh-tape mh-tape--magenta","layout":{"type":"default"}} -->
<div class="wp-block-group mh-tape mh-tape--magenta"><!-- wp:group {"className":"sp-marquee","layout":{"type":"default"}} -->
<div class="wp-block-group sp-marquee"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"mh-tape__t"} -->
<p class="mh-tape__t"><?php echo esc_html( mihon_studio_t( 'in_tape_fees_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group" aria-hidden="true"><!-- wp:paragraph {"className":"mh-tape__t"} -->
<p class="mh-tape__t"><?php echo esc_html( mihon_studio_t( 'in_tape_fees_1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-tape mh-tape--white","layout":{"type":"default"}} -->
<div class="wp-block-group mh-tape mh-tape--white"><!-- wp:group {"className":"sp-marquee","layout":{"type":"default"}} -->
<div class="wp-block-group sp-marquee"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"mh-tape__t"} -->
<p class="mh-tape__t"><?php echo esc_html( mihon_studio_t( 'in_tape_fees_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group" aria-hidden="true"><!-- wp:paragraph {"className":"mh-tape__t"} -->
<p class="mh-tape__t"><?php echo esc_html( mihon_studio_t( 'in_tape_fees_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"price-list","align":"full","className":"mh-sec mh-sec--inner mh-sec--price","layout":{"type":"default"}} -->
<section id="price-list" class="wp-block-group alignfull mh-sec mh-sec--inner mh-sec--price"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-sechead","layout":{"type":"default"}} -->
<div class="wp-block-group mh-sechead"><!-- wp:heading {"level":2,"className":"mh-sh","fontSize":"xx-large"} -->
<h2 class="wp-block-heading mh-sh has-xx-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_fees_pl' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mh-tag"} -->
<p class="mh-tag"><?php echo esc_html( mihon_studio_t( 'fees_excl' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-label"} -->
<p class="mh-label"><?php echo esc_html( mihon_studio_t( 'fees_label' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:table {"className":"mh-ptable"} -->
<figure class="wp-block-table mh-ptable"><table><thead><tr><th><?php echo esc_html( mihon_studio_t( 'in_th_service' ) ); ?></th><th><?php echo esc_html( mihon_studio_t( 'in_th_unit' ) ); ?></th><th><?php echo esc_html( mihon_studio_t( 'in_th_price' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s0_t' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s0_d' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s0_p' ) ); ?></td></tr><tr><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s1_t' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s1_d' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s2_t' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s2_d' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s3_t' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s3_d' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s4_t' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s4_d' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s5_t' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s5_d' ) ); ?></td><td><?php echo esc_html( mihon_studio_t( 'pg_fees_s5_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"payment","align":"full","className":"mh-sec mh-sec--inner","layout":{"type":"default"}} -->
<section id="payment" class="wp-block-group alignfull mh-sec mh-sec--inner"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_fees_1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_fees_1_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_fees_1_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"not-included","align":"full","className":"mh-sec mh-sec--inner","layout":{"type":"default"}} -->
<section id="not-included" class="wp-block-group alignfull mh-sec mh-sec--inner"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_fees_2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_fees_2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_fees_2_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<figure class="mh-ifig"><img src="<?php echo mihon_studio_img( 'img-17.webp' ); ?>" alt="<?php echo mihon_studio_a( 'alt_img17' ); ?>" width="1600" height="1067" loading="lazy"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","anchor":"quotes","align":"full","className":"mh-sec mh-sec--inner","layout":{"type":"default"}} -->
<section id="quotes" class="wp-block-group alignfull mh-sec mh-sec--inner"><!-- wp:group {"className":"mh-in","layout":{"type":"default"}} -->
<div class="wp-block-group mh-in"><!-- wp:group {"className":"mh-isec","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec"><!-- wp:group {"className":"mh-isec__h","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__h"><!-- wp:heading {"level":2,"className":"mh-isec__t","fontSize":"x-large"} -->
<h2 class="wp-block-heading mh-isec__t has-x-large-font-size"><?php echo esc_html( mihon_studio_t( 'in_fees_3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mh-isec__b","layout":{"type":"default"}} -->
<div class="wp-block-group mh-isec__b"><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_fees_3_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mh-prose"} -->
<p class="mh-prose"><?php echo esc_html( mihon_studio_t( 'in_fees_3_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"mh-btns"} -->
<div class="wp-block-buttons mh-btns"><!-- wp:button {"className":"mh-btn mh-btn--pill"} -->
<div class="wp-block-button mh-btn mh-btn--pill"><a class="wp-block-button__link wp-element-button" href="/commission/"><?php echo esc_html( mihon_studio_t( 'cta_commission' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
