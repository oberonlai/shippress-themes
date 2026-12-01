<?php
/**
 * Title: Home: diagonal photo split, headline across the seam, hour pager, stats row
 * Slug: ashiba-college/front-hero
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: Two documentary photographs meeting on a diagonal, a giant serif headline lying across the seam, a white hour pager with a pause disc, and a row of four figures under the photos.
 */
?>
<!-- wp:group {"className":"ac-hero-wrap","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ac-hero-wrap"><!-- wp:group {"className":"ac-hero","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-hero"><!-- wp:group {"className":"ac-hero__field sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ac-hero__field sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ac-pane ac-pane--tower"} -->
<figure class="wp-block-image size-full ac-pane ac-pane--tower"><img src="<?php echo ashiba_college_img( 'img-01-tower-below.webp' ); ?>" alt="<?php echo ashiba_college_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ac-pane ac-pane--register"} -->
<figure class="wp-block-image size-full ac-pane ac-pane--register"><img src="<?php echo ashiba_college_img( 'img-02-register.webp' ); ?>" alt="<?php echo ashiba_college_a( 'alt_img02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ac-hero__seam" aria-hidden="true"><svg viewBox="0 0 100 100" preserveAspectRatio="none" focusable="false"><line class="ac-seam--d" x1="46" y1="100" x2="60" y2="0" stroke="rgba(255,255,255,.8)" stroke-width="2" vector-effect="non-scaling-stroke"/><line class="ac-seam--m" x1="38" y1="100" x2="62" y2="0" stroke="rgba(255,255,255,.8)" stroke-width="2" vector-effect="non-scaling-stroke"/></svg><i class="ac-dot ac-dot--1 is-on" style="left:48.1%;top:85%"></i><i class="ac-dot ac-dot--2" style="left:50.48%;top:68%"></i><i class="ac-dot ac-dot--3" style="left:53%;top:50%"></i><i class="ac-dot ac-dot--4" style="left:55.52%;top:32%"></i><i class="ac-dot ac-dot--5" style="left:57.9%;top:15%"></i></div>
<!-- /wp:html --><!-- wp:group {"className":"ac-in ac-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-hero__text"><!-- wp:heading {"level":1,"className":"ac-h1"} -->
<h1 class="wp-block-heading ac-h1"><span class="ac-h1__l ac-h1__l--1"><?php echo esc_html( ashiba_college_t( 'hero_l1' ) ); ?></span> <span class="ac-h1__l ac-h1__l--2"><em><?php echo esc_html( ashiba_college_t( 'hero_l2' ) ); ?></em></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-lede"} -->
<p class="ac-lede"><?php echo esc_html( ashiba_college_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ac-hero__caption"><p class="ac-cap__t"><?php echo esc_html( ashiba_college_t( 'cap_title' ) ); ?></p><div class="ac-cap__lines" aria-live="off"><span class="ac-cap__l ac-cap__l--1 is-on"><?php echo esc_html( ashiba_college_t( 'cap_1' ) ); ?></span><span class="ac-cap__l ac-cap__l--2"><?php echo esc_html( ashiba_college_t( 'cap_2' ) ); ?></span><span class="ac-cap__l ac-cap__l--3"><?php echo esc_html( ashiba_college_t( 'cap_3' ) ); ?></span><span class="ac-cap__l ac-cap__l--4"><?php echo esc_html( ashiba_college_t( 'cap_4' ) ); ?></span><span class="ac-cap__l ac-cap__l--5"><?php echo esc_html( ashiba_college_t( 'cap_5' ) ); ?></span></div><a class="ac-cap__link" href="#course-day"><span><?php echo esc_html( ashiba_college_t( 'cap_link' ) ); ?></span><svg class="ac-chev" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><circle class="ac-chev__c" cx="12" cy="12" r="12"/><path class="ac-chev__p" d="M10 8l4 4-4 4"/></svg></a></div>
<!-- /wp:html --><!-- wp:html -->
<div class="ac-hero__pager"><nav class="ac-pager" aria-label="<?php echo ashiba_college_a( 'pager_label' ); ?>"><a class="ac-pager__i ac-pager__i--1 is-on" href="#h-0730"><?php echo esc_html( ashiba_college_t( 'pg_1' ) ); ?></a><a class="ac-pager__i ac-pager__i--2" href="#h-0900"><?php echo esc_html( ashiba_college_t( 'pg_2' ) ); ?></a><a class="ac-pager__i ac-pager__i--3" href="#h-1230"><?php echo esc_html( ashiba_college_t( 'pg_3' ) ); ?></a><a class="ac-pager__i ac-pager__i--4" href="#h-1400"><?php echo esc_html( ashiba_college_t( 'pg_4' ) ); ?></a><a class="ac-pager__i ac-pager__i--5" href="#h-1630"><?php echo esc_html( ashiba_college_t( 'pg_5' ) ); ?></a></nav><button class="ac-pause" type="button" aria-label="<?php echo ashiba_college_a( 'pause_label' ); ?>" aria-pressed="false"><span></span><span></span></button></div>
<!-- /wp:html --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-stats","layout":{"type":"default"}} -->
<div class="wp-block-group ac-stats"><!-- wp:group {"className":"ac-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ac-stat"><!-- wp:paragraph {"className":"ac-stat__n sp-count"} -->
<p class="ac-stat__n sp-count"><?php echo esc_html( ashiba_college_t( 'stat1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stat__l"} -->
<p class="ac-stat__l"><?php echo esc_html( ashiba_college_t( 'stat1_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ac-stat"><!-- wp:paragraph {"className":"ac-stat__n sp-count"} -->
<p class="ac-stat__n sp-count"><?php echo esc_html( ashiba_college_t( 'stat2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stat__l"} -->
<p class="ac-stat__l"><?php echo esc_html( ashiba_college_t( 'stat2_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ac-stat"><!-- wp:paragraph {"className":"ac-stat__n sp-count"} -->
<p class="ac-stat__n sp-count"><?php echo esc_html( ashiba_college_t( 'stat3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stat__l"} -->
<p class="ac-stat__l"><?php echo esc_html( ashiba_college_t( 'stat3_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ac-stat"><!-- wp:paragraph {"className":"ac-stat__n sp-count"} -->
<p class="ac-stat__n sp-count"><?php echo esc_html( ashiba_college_t( 'stat4_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stat__l"} -->
<p class="ac-stat__l"><?php echo esc_html( ashiba_college_t( 'stat4_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
