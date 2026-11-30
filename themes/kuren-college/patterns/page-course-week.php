<?php
/**
 * Title: Page: The Course Week
 * Slug: kuren-college/page-course-week
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: T1 head, a linked Monday to Friday axis on a white sheet, then five day sections with alternating photos and what each day logs.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-phead__photo","layout":{"type":"default"}} -->
<div class="wp-block-group kc-phead__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-phead__img"} -->
<figure class="wp-block-image size-full kc-photo kc-phead__img"><img src="<?php echo kuren_college_img( 'p17-assessor.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:html -->
<div class="kc-phead__scrim" aria-hidden="true"></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="kc-phead__wedge" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"kc-in kc-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-phead__in"><!-- wp:group {"className":"kc-sheet kc-phead__sheet","layout":{"type":"default"}} -->
<div class="wp-block-group kc-sheet kc-phead__sheet"><!-- wp:paragraph {"className":"kc-crumb"} -->
<p class="kc-crumb"><a href="<?php echo kuren_college_url( '/' ); ?>"><?php echo esc_html( kuren_college_t( 'crumb_home' ) ); ?></a> <span aria-hidden="true">/</span> <?php echo esc_html( kuren_college_t( 't_course-week' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"className":"kc-h1 kc-h1--page"} /-->
<!-- wp:paragraph {"className":"kc-lede kc-lede--sheet"} -->
<p class="kc-lede kc-lede--sheet"><?php echo esc_html( kuren_college_t( 'course-week_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-axisbar","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-axisbar"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-sheet kc-axissheet","layout":{"type":"default"}} -->
<div class="wp-block-group kc-sheet kc-axissheet"><!-- wp:html -->
<nav class="kc-axis kc-axis--links" aria-label="<?php echo kuren_college_a( 't_course-week' ); ?>"><a class="kc-axis__d" href="#mon"><?php echo esc_html( kuren_college_t( 'day_mon' ) ); ?></a><a class="kc-axis__d" href="#tue"><?php echo esc_html( kuren_college_t( 'day_tue' ) ); ?></a><a class="kc-axis__d" href="#wed"><?php echo esc_html( kuren_college_t( 'day_wed' ) ); ?></a><a class="kc-axis__d" href="#thu"><?php echo esc_html( kuren_college_t( 'day_thu' ) ); ?></a><a class="kc-axis__d" href="#fri"><?php echo esc_html( kuren_college_t( 'day_fri' ) ); ?></a><span class="kc-axis__h"><?php echo esc_html( kuren_college_t( 'week_hours' ) ); ?></span></nav>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day","tagName":"section","align":"full","anchor":"mon","layout":{"type":"default"}} -->
<section id="mon" class="wp-block-group alignfull kc-day"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-split kc-split--media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split kc-split--media"><!-- wp:group {"className":"kc-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p03-outrigger-mat.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p03' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-day__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'course-week_h0' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-day__meta"} -->
<p class="kc-day__meta"><?php echo esc_html( kuren_college_t( 'week_hours' ) ); ?> · <?php echo esc_html( kuren_college_t( 'week_who_mon' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'course-week_b0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-day__log"} -->
<p class="kc-day__log"><strong><?php echo esc_html( kuren_college_t( 'week_logged' ) ); ?></strong> <?php echo esc_html( kuren_college_t( 'day_mon_o' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day kc-day--rev","tagName":"section","align":"full","anchor":"tue","layout":{"type":"default"}} -->
<section id="tue" class="wp-block-group alignfull kc-day kc-day--rev"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-split kc-split--media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split kc-split--media"><!-- wp:group {"className":"kc-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p06-hand-signal.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p06' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-day__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'course-week_h1' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-day__meta"} -->
<p class="kc-day__meta"><?php echo esc_html( kuren_college_t( 'week_hours' ) ); ?> · <?php echo esc_html( kuren_college_t( 'week_who_tue' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'course-week_b1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-day__log"} -->
<p class="kc-day__log"><strong><?php echo esc_html( kuren_college_t( 'week_logged' ) ); ?></strong> <?php echo esc_html( kuren_college_t( 'day_tue_o' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day","tagName":"section","align":"full","anchor":"wed","layout":{"type":"default"}} -->
<section id="wed" class="wp-block-group alignfull kc-day"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-split kc-split--media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split kc-split--media"><!-- wp:group {"className":"kc-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p02-tag-line.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-day__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'course-week_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-day__meta"} -->
<p class="kc-day__meta"><?php echo esc_html( kuren_college_t( 'week_hours' ) ); ?> · <?php echo esc_html( kuren_college_t( 'week_who_wed' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'course-week_b2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-day__log"} -->
<p class="kc-day__log"><strong><?php echo esc_html( kuren_college_t( 'week_logged' ) ); ?></strong> <?php echo esc_html( kuren_college_t( 'day_wed_o' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day kc-day--rev","tagName":"section","align":"full","anchor":"thu","layout":{"type":"default"}} -->
<section id="thu" class="wp-block-group alignfull kc-day kc-day--rev"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-split kc-split--media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split kc-split--media"><!-- wp:group {"className":"kc-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p04-ground-probe.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-day__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'course-week_h3' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-day__meta"} -->
<p class="kc-day__meta"><?php echo esc_html( kuren_college_t( 'week_hours' ) ); ?> · <?php echo esc_html( kuren_college_t( 'week_who_thu' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'course-week_b3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-day__log"} -->
<p class="kc-day__log"><strong><?php echo esc_html( kuren_college_t( 'week_logged' ) ); ?></strong> <?php echo esc_html( kuren_college_t( 'day_thu_o' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-day kc-day--last","tagName":"section","align":"full","anchor":"fri","layout":{"type":"default"}} -->
<section id="fri" class="wp-block-group alignfull kc-day kc-day--last"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-day__only","layout":{"type":"default"}} -->
<div class="wp-block-group kc-day__only"><!-- wp:group {"className":"kc-day__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-day__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'course-week_h4' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-day__meta"} -->
<p class="kc-day__meta"><?php echo esc_html( kuren_college_t( 'week_hours' ) ); ?> · <?php echo esc_html( kuren_college_t( 'week_who_fri' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'course-week_b4' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-day__log"} -->
<p class="kc-day__log"><strong><?php echo esc_html( kuren_college_t( 'week_logged' ) ); ?></strong> <?php echo esc_html( kuren_college_t( 'day_fri_o' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pad","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pad"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:buttons {"className":"kc-actions"} -->
<div class="wp-block-buttons kc-actions"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo kuren_college_url( '/fees/' ); ?>"><?php echo esc_html( kuren_college_t( 'courses_fees_btn' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"kc-btn kc-btn--line"} -->
<div class="wp-block-button kc-btn kc-btn--line"><a class="wp-block-button__link wp-element-button" href="<?php echo kuren_college_url( '/book/' ); ?>"><?php echo esc_html( kuren_college_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
