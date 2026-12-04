<?php
/**
 * Title: Front: split photo, headline and next-cohort card, scarlet stats row
 * Slug: honshitsu-academy/front-hero
 * Categories: honshitsu-academy
 * Keywords: hero
 * Viewport Width: 1440
 * Inserter: no
 * Description: First screen in three equal columns inside a 1320px container: a high-key photograph of a hand marking a printed endpoint list with a red pen on the left (sp-parallax on the photo only, a scarlet 12-weeks disc, dot grid and amber ring at its corner), the three-line headline and the one preview button in the centre, a white next-cohort card on the right, and a full-width scarlet stats row with three counting figures.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ha-hero","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull ha-hero"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:group {"className":"ha-hero__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ha-hero__grid"><!-- wp:group {"className":"ha-hero__c1","layout":{"type":"default"}} -->
<div class="wp-block-group ha-hero__c1"><!-- wp:group {"className":"ha-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ha-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ha-hero__fig"} -->
<figure class="wp-block-image size-full ha-hero__fig"><img src="<?php echo honshitsu_academy_img( 'hero-hand-redpen.webp' ); ?>" alt="<?php echo honshitsu_academy_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ha-deco" aria-hidden="true"><svg class="ha-dots" viewBox="0 0 85 85" width="85" height="85" aria-hidden="true" focusable="false"><g fill="#FFB0BE"><circle cx="4" cy="4" r="2"/><circle cx="4" cy="16" r="2"/><circle cx="16" cy="16" r="2"/><circle cx="4" cy="28" r="2"/><circle cx="16" cy="28" r="2"/><circle cx="28" cy="28" r="2"/><circle cx="4" cy="40" r="2"/><circle cx="16" cy="40" r="2"/><circle cx="28" cy="40" r="2"/><circle cx="40" cy="40" r="2"/><circle cx="4" cy="52" r="2"/><circle cx="16" cy="52" r="2"/><circle cx="28" cy="52" r="2"/><circle cx="40" cy="52" r="2"/><circle cx="52" cy="52" r="2"/><circle cx="4" cy="64" r="2"/><circle cx="16" cy="64" r="2"/><circle cx="28" cy="64" r="2"/><circle cx="40" cy="64" r="2"/><circle cx="52" cy="64" r="2"/><circle cx="64" cy="64" r="2"/><circle cx="4" cy="76" r="2"/><circle cx="16" cy="76" r="2"/><circle cx="28" cy="76" r="2"/><circle cx="40" cy="76" r="2"/><circle cx="52" cy="76" r="2"/><circle cx="64" cy="76" r="2"/><circle cx="76" cy="76" r="2"/></g></svg><svg class="ha-ring" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="11" fill="none" stroke="#FFC23D" stroke-width="2"/></svg></div><div class="ha-disc sp-reveal sp-reveal--zoom"><span class="ha-disc__n"><?php echo esc_html( honshitsu_academy_t( 'hero_disc_a' ) ); ?></span><span class="ha-disc__u"><?php echo esc_html( honshitsu_academy_t( 'hero_disc_b' ) ); ?></span></div>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-hero__c2","layout":{"type":"default"}} -->
<div class="wp-block-group ha-hero__c2"><!-- wp:paragraph {"className":"ha-eyebrow"} -->
<p class="ha-eyebrow"><?php echo esc_html( honshitsu_academy_t( 'hero_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ha-hero__h1"} -->
<h1 class="wp-block-heading ha-hero__h1"><span class="ha-l"><?php echo esc_html( honshitsu_academy_t( 'hero_h1_a' ) ); ?></span> <span class="ha-l"><?php echo esc_html( honshitsu_academy_t( 'hero_h1_b' ) ); ?></span> <span class="ha-l"><?php echo esc_html( honshitsu_academy_t( 'hero_h1_c' ) ); ?> <em><?php echo esc_html( honshitsu_academy_t( 'hero_h1_em' ) ); ?></em> <?php echo esc_html( honshitsu_academy_t( 'hero_h1_d' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-hero__lede"} -->
<p class="ha-hero__lede"><?php echo esc_html( honshitsu_academy_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ha-hero__act","layout":{"type":"default"}} -->
<div class="wp-block-group ha-hero__act"><!-- wp:buttons {"className":"ha-btns ha-btn--scarlet-wrap"} -->
<div class="wp-block-buttons ha-btns ha-btn--scarlet-wrap"><!-- wp:button {"className":"ha-btn ha-btn--scarlet"} -->
<div class="wp-block-button ha-btn ha-btn--scarlet"><a class="wp-block-button__link wp-element-button" href="<?php echo honshitsu_academy_url( '/#curriculum' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"ha-hero__more"} -->
<p class="ha-hero__more"><a href="<?php echo honshitsu_academy_url( '/#modules' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'hero_link' ) ); ?> <svg class="ha-chev" viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 4l6 6-6 6"/></svg></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-hero__c3","layout":{"type":"default"}} -->
<div class="wp-block-group ha-hero__c3"><!-- wp:group {"className":"ha-ncard","layout":{"type":"default"}} -->
<div class="wp-block-group ha-ncard"><!-- wp:paragraph {"className":"ha-ncard__label"} -->
<p class="ha-ncard__label"><?php echo esc_html( honshitsu_academy_t( 'nc_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-ncard__date"} -->
<p class="ha-ncard__date"><?php echo esc_html( honshitsu_academy_t( 'nc_date' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-ncard__line"} -->
<p class="ha-ncard__line"><?php echo esc_html( honshitsu_academy_t( 'nc_l1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-ncard__line"} -->
<p class="ha-ncard__line"><?php echo esc_html( honshitsu_academy_t( 'nc_l2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-ncard__fee"} -->
<p class="ha-ncard__fee"><strong><?php echo esc_html( honshitsu_academy_t( 'nc_fee' ) ); ?></strong> <?php echo esc_html( honshitsu_academy_t( 'nc_fee_u' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ha-btns ha-btn--line-wrap"} -->
<div class="wp-block-buttons ha-btns ha-btn--line-wrap"><!-- wp:button {"className":"ha-btn ha-btn--line"} -->
<div class="wp-block-button ha-btn ha-btn--line"><a class="wp-block-button__link wp-element-button" href="<?php echo honshitsu_academy_url( '/#curriculum' ); ?>"><?php echo esc_html( honshitsu_academy_t( 'nc_btn' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ha-scroll" aria-hidden="true"><span class="ha-scroll__t">Scroll</span><svg class="ha-scroll__c" viewBox="0 0 50 50" width="50" height="50" focusable="false"><circle cx="25" cy="25" r="24" fill="none" stroke="#FF0033" stroke-width="2"/><path d="M25 14v20M17 27l8 8 8-8" fill="none" stroke="#FF0033" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
<!-- /wp:html --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ha-stats","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-stats"><!-- wp:group {"className":"ha-stats__in","layout":{"type":"default"}} -->
<div class="wp-block-group ha-stats__in"><!-- wp:group {"className":"ha-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ha-stat"><!-- wp:paragraph {"className":"ha-stat__n sp-count"} -->
<p class="ha-stat__n sp-count"><?php echo esc_html( honshitsu_academy_t( 'st_1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-stat__l"} -->
<p class="ha-stat__l"><?php echo esc_html( honshitsu_academy_t( 'st_1_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ha-stat"><!-- wp:paragraph {"className":"ha-stat__n sp-count"} -->
<p class="ha-stat__n sp-count"><?php echo esc_html( honshitsu_academy_t( 'st_2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-stat__l"} -->
<p class="ha-stat__l"><?php echo esc_html( honshitsu_academy_t( 'st_2_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ha-stat","layout":{"type":"default"}} -->
<div class="wp-block-group ha-stat"><!-- wp:paragraph {"className":"ha-stat__n sp-count"} -->
<p class="ha-stat__n sp-count"><?php echo esc_html( honshitsu_academy_t( 'st_3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ha-stat__l"} -->
<p class="ha-stat__l"><?php echo esc_html( honshitsu_academy_t( 'st_3_l' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
