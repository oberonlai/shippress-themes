<?php
/**
 * Title: Page: fees
 * Slug: shanai-academy/page-fees
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ruled split head, head photo with badge, an ink stage with the three formats, the fee ledger and the terms.
 */
?>
<!-- wp:group {"className":"sa-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-phead"><!-- wp:group {"className":"sa-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-phead__grid"><!-- wp:heading {"level":1,"className":"sa-phead__h"} -->
<h1 class="wp-block-heading sa-phead__h"><span class="sa-phead__l"><?php echo esc_html( shanai_academy_t( 'ph_fees_l' ) ); ?></span><span class="sa-phead__rule"></span><span class="sa-phead__r"><?php echo esc_html( shanai_academy_t( 'ph_fees_r' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-in sa-phead__lead","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-phead__lead"><!-- wp:paragraph {"className":"sa-lead sa-lead--dark"} -->
<p class="sa-lead sa-lead--dark"><?php echo esc_html( shanai_academy_t( 'lead_fees' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-in sa-pshot","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-pshot"><!-- wp:group {"className":"sa-fig sa-fig--p","layout":{"type":"default"}} -->
<div class="wp-block-group sa-fig sa-fig--p"><!-- wp:image {"aspectRatio":"21/9","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"sa-frame"} -->
<figure class="wp-block-image size-full sa-frame"><img src="<?php echo shanai_academy_img( 'fees-pages.webp' ); ?>" alt="<?php echo shanai_academy_a( 'alt_p14' ); ?>" style="aspect-ratio:21/9;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sa-band8","layout":{"type":"default"}} -->
<div class="wp-block-group sa-band8"></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-badge sa-badge--md","layout":{"type":"default"}} -->
<div class="wp-block-group sa-badge sa-badge--md"><!-- wp:paragraph {"className":"sa-badge__n sa-badge__n--s"} -->
<p class="sa-badge__n sa-badge__n--s"><?php echo esc_html( shanai_academy_t( 'fe_badge_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-badge__t"} -->
<p class="sa-badge__t"><?php echo esc_html( shanai_academy_t( 'fe_badge_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-stage-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-stage-sec"><!-- wp:group {"className":"sa-stage","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stage"><!-- wp:group {"className":"sa-stage__l","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stage__l"><!-- wp:paragraph {"className":"sa-eyebrow sa-eyebrow--mint"} -->
<p class="sa-eyebrow sa-eyebrow--mint"><?php echo esc_html( shanai_academy_t( 'fmt_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sa-h3 sa-h3--w"} -->
<h3 class="wp-block-heading sa-h3 sa-h3--w"><?php echo esc_html( shanai_academy_t( 'fe_st_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-stage__p"} -->
<p class="sa-stage__p"><?php echo esc_html( shanai_academy_t( 'fe_st_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-stage__r sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sa-stage__r sp-stagger"><!-- wp:group {"className":"sa-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-card sp-reveal sp-reveal--up" id="format-1"><!-- wp:paragraph {"className":"sa-card__l"} -->
<p class="sa-card__l"><?php echo esc_html( shanai_academy_t( 'fmt1_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__p"} -->
<p class="sa-card__p"><?php echo esc_html( shanai_academy_t( 'fmt1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__f"} -->
<p class="sa-card__f"><?php echo esc_html( shanai_academy_t( 'fmt1_f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-card sp-reveal sp-reveal--up" id="format-2"><!-- wp:paragraph {"className":"sa-card__l"} -->
<p class="sa-card__l"><?php echo esc_html( shanai_academy_t( 'fmt2_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__p"} -->
<p class="sa-card__p"><?php echo esc_html( shanai_academy_t( 'fmt2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__f"} -->
<p class="sa-card__f"><?php echo esc_html( shanai_academy_t( 'fmt2_f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-card sp-reveal sp-reveal--up" id="format-3"><!-- wp:paragraph {"className":"sa-card__l"} -->
<p class="sa-card__l"><?php echo esc_html( shanai_academy_t( 'fmt3_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__p"} -->
<p class="sa-card__p"><?php echo esc_html( shanai_academy_t( 'fmt3_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-card__f"} -->
<p class="sa-card__f"><?php echo esc_html( shanai_academy_t( 'fmt3_f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-fees-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-fees-sec" id="ledger"><!-- wp:group {"className":"sa-in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in"><!-- wp:group {"className":"sa-fees__head","layout":{"type":"default"}} -->
<div class="wp-block-group sa-fees__head"><!-- wp:heading {"level":2,"className":"sa-h2"} -->
<h2 class="wp-block-heading sa-h2"><?php echo esc_html( shanai_academy_t( 'fe_led_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sa-sub"} -->
<p class="sa-sub"><?php echo esc_html( shanai_academy_t( 'fe_led_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:table {"className":"sa-fees"} -->
<figure class="wp-block-table sa-fees"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( shanai_academy_t( 'fee_th1' ) ); ?></th><th><?php echo esc_html( shanai_academy_t( 'fee_th2' ) ); ?></th><th><?php echo esc_html( shanai_academy_t( 'fee_th3' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( shanai_academy_t( 'fee1_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee1_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee2_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee2_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee3_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee3_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee4_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee4_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee5_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee5_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( shanai_academy_t( 'fee6_n' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee6_d' ) ); ?></td><td><?php echo esc_html( shanai_academy_t( 'fee6_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"sa-sub sa-sub--after"} -->
<p class="sa-sub sa-sub--after"><?php echo esc_html( shanai_academy_t( 'fe_led_after' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-lf sa-sec--paper","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-lf sa-sec--paper"><!-- wp:group {"className":"sa-in sa-lf__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-lf__in"><!-- wp:group {"className":"sa-lf__h","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__h"><!-- wp:heading {"level":2,"className":"sa-h2s sa-lf__t"} -->
<h2 class="wp-block-heading sa-h2s sa-lf__t"><?php echo esc_html( shanai_academy_t( 'fe_fmt_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-lf__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_fmt_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_fmt_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_fmt_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-lf","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-lf"><!-- wp:group {"className":"sa-in sa-lf__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-lf__in"><!-- wp:group {"className":"sa-lf__h","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__h"><!-- wp:heading {"level":2,"className":"sa-h2s sa-lf__t"} -->
<h2 class="wp-block-heading sa-h2s sa-lf__t"><?php echo esc_html( shanai_academy_t( 'fe_inv_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-lf__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_inv_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_inv_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_inv_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sa-sec sa-lf sa-sec--paper","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-lf sa-sec--paper"><!-- wp:group {"className":"sa-in sa-lf__in","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-lf__in"><!-- wp:group {"className":"sa-lf__h","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__h"><!-- wp:heading {"level":2,"className":"sa-h2s sa-lf__t"} -->
<h2 class="wp-block-heading sa-h2s sa-lf__t"><?php echo esc_html( shanai_academy_t( 'fe_can_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-lf__b sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sa-lf__b sp-reveal sp-reveal--up"><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_can_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_can_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_can_p3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'fe_can_p4' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sa-link"} -->
<p class="sa-link"><a href="/enrol/"><?php echo esc_html( shanai_academy_t( 'fe_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
