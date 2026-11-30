<?php
/**
 * Title: Hours card: circle-mark grid
 * Slug: shikai-clinic/hours-card
 * Categories: shikai-clinic
 * Keywords: eye clinic, hours, opening
 * Viewport Width: 1440
 * Description: The circle-mark opening hours grid with a dark header row and its key, for the inner pages.
 */
?>
<!-- wp:group {"className":"sk-hourswrap","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hourswrap"><!-- wp:group {"className":"sk-hourscard","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hourscard"><!-- wp:table {"className":"sk-hours","hasFixedLayout":true} -->
<figure class="wp-block-table sk-hours"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( shikai_clinic_t( 'hrs_hours' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_mon' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_tue' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_wed' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_thu' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_fri' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_sat' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_sun' ) ); ?></th></tr></thead><tbody><tr><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'hrs_morning' ) ); ?></span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td>△</td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td>△</td><td>–</td></tr><tr><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'hrs_afternoon' ) ); ?></span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td>–</td><td>–</td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"sk-hourscard__key"} -->
<p class="sk-hourscard__key"><?php echo esc_html( shikai_clinic_t( 'hrs_legend' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
