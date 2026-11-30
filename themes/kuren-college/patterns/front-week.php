<?php
/**
 * Title: Home: the course week sheet
 * Slug: kuren-college/front-week
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: Caps title and a white ruled sheet that laps over the wedge: a horizontal Monday to Friday axis and five 64 px rows with what each day logs.
 */
?>
<!-- wp:group {"className":"kc-week","tagName":"section","align":"full","layout":{"type":"default"},"anchor":"week"} -->
<section id="week" class="wp-block-group alignfull kc-week"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'week_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"kc-sheet sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-sheet sp-reveal sp-reveal--up"><!-- wp:html -->
<div class="kc-axis" aria-hidden="true"><span class="kc-axis__d"><?php echo esc_html( kuren_college_t( 'day_mon' ) ); ?></span><span class="kc-axis__d"><?php echo esc_html( kuren_college_t( 'day_tue' ) ); ?></span><span class="kc-axis__d"><?php echo esc_html( kuren_college_t( 'day_wed' ) ); ?></span><span class="kc-axis__d"><?php echo esc_html( kuren_college_t( 'day_thu' ) ); ?></span><span class="kc-axis__d"><?php echo esc_html( kuren_college_t( 'day_fri' ) ); ?></span><span class="kc-axis__h"><?php echo esc_html( kuren_college_t( 'week_hours' ) ); ?></span></div>
<!-- /wp:html --><!-- wp:html -->
<a class="kc-row" href="<?php echo kuren_college_url( '/course-week/#mon' ); ?>"><span class="kc-row__d"><?php echo esc_html( kuren_college_t( 'day_mon' ) ); ?></span><span class="kc-row__t"><?php echo esc_html( kuren_college_t( 'day_mon_t' ) ); ?></span><span class="kc-row__o"><?php echo esc_html( kuren_college_t( 'day_mon_o' ) ); ?></span><svg class="kc-chev" viewBox="0 0 14 14" width="14" height="14" aria-hidden="true" focusable="false"><path d="M4 1.5 9.5 7 4 12.5" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
<!-- /wp:html --><!-- wp:html -->
<a class="kc-row" href="<?php echo kuren_college_url( '/course-week/#tue' ); ?>"><span class="kc-row__d"><?php echo esc_html( kuren_college_t( 'day_tue' ) ); ?></span><span class="kc-row__t"><?php echo esc_html( kuren_college_t( 'day_tue_t' ) ); ?></span><span class="kc-row__o"><?php echo esc_html( kuren_college_t( 'day_tue_o' ) ); ?></span><svg class="kc-chev" viewBox="0 0 14 14" width="14" height="14" aria-hidden="true" focusable="false"><path d="M4 1.5 9.5 7 4 12.5" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
<!-- /wp:html --><!-- wp:html -->
<a class="kc-row" href="<?php echo kuren_college_url( '/course-week/#wed' ); ?>"><span class="kc-row__d"><?php echo esc_html( kuren_college_t( 'day_wed' ) ); ?></span><span class="kc-row__t"><?php echo esc_html( kuren_college_t( 'day_wed_t' ) ); ?></span><span class="kc-row__o"><?php echo esc_html( kuren_college_t( 'day_wed_o' ) ); ?></span><svg class="kc-chev" viewBox="0 0 14 14" width="14" height="14" aria-hidden="true" focusable="false"><path d="M4 1.5 9.5 7 4 12.5" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
<!-- /wp:html --><!-- wp:html -->
<a class="kc-row" href="<?php echo kuren_college_url( '/course-week/#thu' ); ?>"><span class="kc-row__d"><?php echo esc_html( kuren_college_t( 'day_thu' ) ); ?></span><span class="kc-row__t"><?php echo esc_html( kuren_college_t( 'day_thu_t' ) ); ?></span><span class="kc-row__o"><?php echo esc_html( kuren_college_t( 'day_thu_o' ) ); ?></span><svg class="kc-chev" viewBox="0 0 14 14" width="14" height="14" aria-hidden="true" focusable="false"><path d="M4 1.5 9.5 7 4 12.5" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
<!-- /wp:html --><!-- wp:html -->
<a class="kc-row" href="<?php echo kuren_college_url( '/course-week/#fri' ); ?>"><span class="kc-row__d"><?php echo esc_html( kuren_college_t( 'day_fri' ) ); ?></span><span class="kc-row__t"><?php echo esc_html( kuren_college_t( 'day_fri_t' ) ); ?></span><span class="kc-row__o"><?php echo esc_html( kuren_college_t( 'day_fri_o' ) ); ?></span><svg class="kc-chev" viewBox="0 0 14 14" width="14" height="14" aria-hidden="true" focusable="false"><path d="M4 1.5 9.5 7 4 12.5" fill="none" stroke="currentColor" stroke-width="2"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-week__foot","layout":{"type":"default"}} -->
<div class="wp-block-group kc-week__foot"><!-- wp:paragraph {"className":"kc-week__note"} -->
<p class="kc-week__note"><?php echo esc_html( kuren_college_t( 'week_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="<?php echo kuren_college_url( '/course-week/' ); ?>"><?php echo esc_html( kuren_college_t( 'week_more' ) ); ?> &rarr;</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
