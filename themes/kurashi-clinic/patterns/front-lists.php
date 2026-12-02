<?php
/**
 * Title: Home: three lists, notes, fees and hours
 * Slug: kurashi-clinic/front-lists
 * Categories: kurashi-clinic
 * Keywords: clinic, notes, fees, hours
 * Viewport Width: 1440
 * Description: Three plain columns with hairline rows: the latest three notes with a category chip, five fees with right-aligned prices, and the opening hours and address.
 */
?>
<!-- wp:group {"className":"kc-lists","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-lists"><!-- wp:group {"className":"kc-lists__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-lists__in"><!-- wp:group {"className":"kc-list sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-list sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"kc-list__h"} -->
<h3 class="wp-block-heading kc-list__h"><?php echo esc_html( kurashi_clinic_t( 'ls_notes' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"kc-post","layout":{"type":"default"}} -->
<div class="wp-block-group kc-post"><!-- wp:group {"className":"kc-post__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group kc-post__meta"><!-- wp:post-date {"format":"Y.m.d"} /-->

<!-- wp:post-terms {"term":"category"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":4,"isLink":true} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --><!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="<?php echo kurashi_clinic_url( '/news/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ls_notes_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-list","layout":{"type":"default"}} -->
<div class="wp-block-group kc-list"><!-- wp:heading {"level":3,"className":"kc-list__h"} -->
<h3 class="wp-block-heading kc-list__h"><?php echo esc_html( kurashi_clinic_t( 'ls_fees' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'fee_1_n' ) ); ?></span><span class="kc-row__p"><?php echo esc_html( kurashi_clinic_t( 'fee_1_p' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'fee_2_n' ) ); ?></span><span class="kc-row__p"><?php echo esc_html( kurashi_clinic_t( 'fee_2_p' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'fee_3_n' ) ); ?></span><span class="kc-row__p"><?php echo esc_html( kurashi_clinic_t( 'fee_3_p' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'fee_4_n' ) ); ?></span><span class="kc-row__p"><?php echo esc_html( kurashi_clinic_t( 'fee_4_p' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'fee_5_n' ) ); ?></span><span class="kc-row__p"><?php echo esc_html( kurashi_clinic_t( 'fee_5_p' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="<?php echo kurashi_clinic_url( '/fees/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ls_fees_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-list sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-list sp-reveal sp-reveal--up"><!-- wp:heading {"level":3,"className":"kc-list__h"} -->
<h3 class="wp-block-heading kc-list__h"><?php echo esc_html( kurashi_clinic_t( 'ls_hours' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'hr_1_n' ) ); ?></span><span class="kc-row__v"><?php echo esc_html( kurashi_clinic_t( 'hr_1_v' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'hr_2_n' ) ); ?></span><span class="kc-row__v"><?php echo esc_html( kurashi_clinic_t( 'hr_2_v' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'hr_3_n' ) ); ?></span><span class="kc-row__v"><?php echo esc_html( kurashi_clinic_t( 'hr_3_v' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:html -->
<p class="kc-row"><span class="kc-row__n"><?php echo esc_html( kurashi_clinic_t( 'hr_4_n' ) ); ?></span><span class="kc-row__v"><?php echo esc_html( kurashi_clinic_t( 'hr_4_v' ) ); ?></span></p>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="<?php echo kurashi_clinic_url( '/contact/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ls_hours_all' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
