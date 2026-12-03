<?php
/**
 * Title: Home: framed window and 12-week sheet
 * Slug: kikitori-cohort/front-hero
 * Categories: kikitori-cohort
 * Keywords: home
 * Viewport Width: 1440
 * Description: Off-white ground, a rounded 16:9 documentary photo with slow parallax, a solid sunflower 12-week timeline sheet that overlaps its foot, the headline below, one ink pill.
 */
?>
<!-- wp:group {"className":"kc-hero","tagName":"section","align":"full","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull kc-hero"><!-- wp:group {"className":"kc-frame sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group kc-frame sp-parallax"><!-- wp:html -->
<figure class="kc-frame__fig"><img src="<?php echo kikitori_cohort_img( 'p01.webp' ); ?>" alt="<?php echo kikitori_cohort_a( 'alt_p01' ); ?>" width="1280" height="720" fetchpriority="high"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group kc-sheet"><!-- wp:html -->
<div class="kc-sheet__l"><p class="kc-sheet__n"><span class="kc-sheet__num sp-count">12</span> <span class="kc-sheet__u"><?php echo esc_html( kikitori_cohort_t( 'sheet_weeks' ) ); ?></span></p><p class="kc-sheet__s"><?php echo esc_html( kikitori_cohort_t( 'sheet_cohort' ) ); ?></p></div><div class="kc-sheet__c" role="img" aria-label="<?php echo kikitori_cohort_a( 'sheet_aria' ); ?>"><div class="kc-ph kc-ph--1"><span class="kc-ph__l"><b><?php echo esc_html( kikitori_cohort_t( 'ph1' ) ); ?></b></span><span class="kc-ph__c"><span class="kc-wk"></span><span class="kc-wk"></span><span class="kc-wk"></span><span class="kc-wk"></span></span></div><div class="kc-ph kc-ph--2"><span class="kc-ph__l"><b><?php echo esc_html( kikitori_cohort_t( 'ph2' ) ); ?></b></span><span class="kc-ph__c"><span class="kc-wk"></span><span class="kc-wk"></span><span class="kc-wk"></span><span class="kc-wk"></span></span></div><div class="kc-ph kc-ph--3"><span class="kc-ph__l"><b><?php echo esc_html( kikitori_cohort_t( 'ph3' ) ); ?></b></span><span class="kc-ph__c"><span class="kc-wk"></span><span class="kc-wk"></span><span class="kc-wk"></span><span class="kc-wk"></span></span></div></div><p class="kc-sheet__r"><?php echo esc_html( kikitori_cohort_t( 'sheet_demo' ) ); ?></p>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:html -->
<p class="kc-sheet-note"><span><?php echo esc_html( kikitori_cohort_t( 'ph1' ) ); ?></span><span><?php echo esc_html( kikitori_cohort_t( 'ph2' ) ); ?></span><span><?php echo esc_html( kikitori_cohort_t( 'ph3' ) ); ?></span><span><?php echo esc_html( kikitori_cohort_t( 'sheet_demo' ) ); ?></span></p>
<!-- /wp:html --><!-- wp:group {"className":"kc-hero__text kc-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__text kc-wide"><!-- wp:group {"className":"kc-hero__l","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__l"><!-- wp:paragraph {"className":"kc-eyebrow"} -->
<p class="kc-eyebrow"><?php echo esc_html( kikitori_cohort_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kc-h1"} -->
<h1 class="wp-block-heading kc-h1"><?php echo esc_html( kikitori_cohort_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-hero__r","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__r"><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kikitori_cohort_t( 'hero_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"kc-hero__act","layout":{"type":"default"}} -->
<div class="wp-block-group kc-hero__act"><!-- wp:buttons {"className":"kc-btns "} -->
<div class="wp-block-buttons kc-btns "><!-- wp:button {"className":"kc-pill"} -->
<div class="wp-block-button kc-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo kikitori_cohort_url( '/admissions/' ); ?>"><?php echo esc_html( kikitori_cohort_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"kc-textlink"} -->
<p class="kc-textlink"><a href="#syllabus"><?php echo esc_html( kikitori_cohort_t( 'hero_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
