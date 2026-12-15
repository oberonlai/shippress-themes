<?php
/**
 * Title: Home: session calendar with seats left
 * Slug: hyoban-partners/front-calendar
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Four date sheets with the seats left as a promo numeral and a Book this date button each.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"calendar","className":"hp-sec","layout":{"type":"default"}} -->
<section id="calendar" class="wp-block-group alignfull hp-sec"><!-- wp:group {"className":"hp-in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in"><!-- wp:group {"className":"hp-strip","layout":{"type":"default"}} -->
<div class="wp-block-group hp-strip"><!-- wp:paragraph {"className":"hp-eyebrow"} -->
<p class="hp-eyebrow"><?php echo esc_html( hyoban_partners_t( 'cal_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"className":"hp-h2"} -->
<h2 class="wp-block-heading hp-h2"><?php echo esc_html( hyoban_partners_t( 'cal_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-dates sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group hp-dates sp-stagger"><!-- wp:group {"className":"hp-sheet hp-date sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet hp-date sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"hp-date__d"} -->
<h3 class="wp-block-heading hp-date__d"><?php echo esc_html( hyoban_partners_t( 'bar_d1' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hp-date__f"} -->
<p class="hp-date__f"><?php echo esc_html( hyoban_partners_t( 'cal_1_fmt' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-promo hp-promo--seats sp-reveal sp-count"} -->
<p class="hp-promo hp-promo--seats sp-reveal sp-count"><span class="hp-promo__n"><?php echo esc_html( hyoban_partners_t( 'cal_seats_n1' ) ); ?></span> <span class="hp-promo__u"><?php echo esc_html( hyoban_partners_t( 'cal_seats_of' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-btn hp-btn--red"} -->
<p class="hp-btn hp-btn--red"><a href="mailto:hello@hyoban-partners.example?subject=<?php echo rawurlencode( hyoban_partners_t( 'cal_subject_1' ) ); ?>"><?php echo esc_html( hyoban_partners_t( 'cal_btn' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-sheet hp-date sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet hp-date sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"hp-date__d"} -->
<h3 class="wp-block-heading hp-date__d"><?php echo esc_html( hyoban_partners_t( 'bar_d2' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hp-date__f"} -->
<p class="hp-date__f"><?php echo esc_html( hyoban_partners_t( 'cal_2_fmt' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-promo hp-promo--seats sp-reveal sp-count"} -->
<p class="hp-promo hp-promo--seats sp-reveal sp-count"><span class="hp-promo__n"><?php echo esc_html( hyoban_partners_t( 'cal_seats_n2' ) ); ?></span> <span class="hp-promo__u"><?php echo esc_html( hyoban_partners_t( 'cal_seats_of' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-btn hp-btn--red"} -->
<p class="hp-btn hp-btn--red"><a href="mailto:hello@hyoban-partners.example?subject=<?php echo rawurlencode( hyoban_partners_t( 'cal_subject_2' ) ); ?>"><?php echo esc_html( hyoban_partners_t( 'cal_btn' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-sheet hp-date sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet hp-date sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"hp-date__d"} -->
<h3 class="wp-block-heading hp-date__d"><?php echo esc_html( hyoban_partners_t( 'bar_d3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hp-date__f"} -->
<p class="hp-date__f"><?php echo esc_html( hyoban_partners_t( 'cal_3_fmt' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-promo hp-promo--seats sp-reveal sp-count"} -->
<p class="hp-promo hp-promo--seats sp-reveal sp-count"><span class="hp-promo__n"><?php echo esc_html( hyoban_partners_t( 'cal_seats_n3' ) ); ?></span> <span class="hp-promo__u"><?php echo esc_html( hyoban_partners_t( 'cal_seats_of' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-btn hp-btn--red"} -->
<p class="hp-btn hp-btn--red"><a href="mailto:hello@hyoban-partners.example?subject=<?php echo rawurlencode( hyoban_partners_t( 'cal_subject_3' ) ); ?>"><?php echo esc_html( hyoban_partners_t( 'cal_btn' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-sheet hp-date sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet hp-date sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"hp-date__d"} -->
<h3 class="wp-block-heading hp-date__d"><?php echo esc_html( hyoban_partners_t( 'bar_d4' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hp-date__f"} -->
<p class="hp-date__f"><?php echo esc_html( hyoban_partners_t( 'cal_4_fmt' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-promo hp-promo--seats sp-reveal sp-count"} -->
<p class="hp-promo hp-promo--seats sp-reveal sp-count"><span class="hp-promo__n"><?php echo esc_html( hyoban_partners_t( 'cal_seats_n4' ) ); ?></span> <span class="hp-promo__u"><?php echo esc_html( hyoban_partners_t( 'cal_seats_of' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-btn hp-btn--red"} -->
<p class="hp-btn hp-btn--red"><a href="mailto:hello@hyoban-partners.example?subject=<?php echo rawurlencode( hyoban_partners_t( 'cal_subject_4' ) ); ?>"><?php echo esc_html( hyoban_partners_t( 'cal_btn' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
