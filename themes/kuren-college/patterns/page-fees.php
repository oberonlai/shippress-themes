<?php
/**
 * Title: Page: Fees and Dates
 * Slug: kuren-college/page-fees
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: Fee table in an outline frame (full width on desktop, stacked on mobile), what the fee covers, holding a place, and the intake figures on staggered squares.
 */
?>
<!-- wp:group {"className":"kc-pagehead kc-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pagehead kc-pagehead--plain"><!-- wp:group {"className":"kc-in kc-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-pagehead__in"><!-- wp:paragraph {"className":"kc-crumb"} -->
<p class="kc-crumb"><a href="<?php echo kuren_college_url( '/' ); ?>"><?php echo esc_html( kuren_college_t( 'crumb_home' ) ); ?></a> <span aria-hidden="true">/</span> <?php echo esc_html( kuren_college_t( 't_fees' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"className":"kc-h1 kc-h1--page"} /-->
<!-- wp:paragraph {"className":"kc-lede kc-lede--plain"} -->
<p class="kc-lede kc-lede--plain"><?php echo esc_html( kuren_college_t( 'fees_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pad kc-fees kc-fees--page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pad kc-fees kc-fees--page"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-frame kc-frame--fees","layout":{"type":"default"}} -->
<div class="wp-block-group kc-frame kc-frame--fees"><!-- wp:paragraph {"className":"kc-card__legend"} -->
<p class="kc-card__legend"><?php echo esc_html( kuren_college_t( 'fees_legend' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<div class="kc-tablewrap"><table class="kc-table"><thead><tr><th scope="col"><?php echo esc_html( kuren_college_t( 'th_course' ) ); ?></th><th scope="col"><?php echo esc_html( kuren_college_t( 'th_days' ) ); ?></th><th scope="col"><?php echo esc_html( kuren_college_t( 'th_leave' ) ); ?></th><th scope="col" class="kc-price"><?php echo esc_html( kuren_college_t( 'th_price' ) ); ?></th></tr></thead><tbody><tr><th scope="row" data-label="<?php echo kuren_college_a( 'th_course' ); ?>"><?php echo esc_html( kuren_college_t( 'fee1_c' ) ); ?></th><td data-label="<?php echo kuren_college_a( 'th_days' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_days' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee1_d' ) ); ?></td><td data-label="<?php echo kuren_college_a( 'th_leave' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_leave' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee1_l' ) ); ?></td><td class="kc-price" data-label="<?php echo kuren_college_a( 'th_price' ); ?>"><?php echo esc_html( kuren_college_t( 'fee1_p' ) ); ?></td></tr><tr><th scope="row" data-label="<?php echo kuren_college_a( 'th_course' ); ?>"><?php echo esc_html( kuren_college_t( 'fee2_c' ) ); ?></th><td data-label="<?php echo kuren_college_a( 'th_days' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_days' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee2_d' ) ); ?></td><td data-label="<?php echo kuren_college_a( 'th_leave' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_leave' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee2_l' ) ); ?></td><td class="kc-price" data-label="<?php echo kuren_college_a( 'th_price' ); ?>"><?php echo esc_html( kuren_college_t( 'fee2_p' ) ); ?></td></tr><tr><th scope="row" data-label="<?php echo kuren_college_a( 'th_course' ); ?>"><?php echo esc_html( kuren_college_t( 'fee3_c' ) ); ?></th><td data-label="<?php echo kuren_college_a( 'th_days' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_days' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee3_d' ) ); ?></td><td data-label="<?php echo kuren_college_a( 'th_leave' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_leave' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee3_l' ) ); ?></td><td class="kc-price" data-label="<?php echo kuren_college_a( 'th_price' ); ?>"><?php echo esc_html( kuren_college_t( 'fee3_p' ) ); ?></td></tr><tr><th scope="row" data-label="<?php echo kuren_college_a( 'th_course' ); ?>"><?php echo esc_html( kuren_college_t( 'fee4_c' ) ); ?></th><td data-label="<?php echo kuren_college_a( 'th_days' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_days' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee4_d' ) ); ?></td><td data-label="<?php echo kuren_college_a( 'th_leave' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_leave' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee4_l' ) ); ?></td><td class="kc-price" data-label="<?php echo kuren_college_a( 'th_price' ); ?>"><?php echo esc_html( kuren_college_t( 'fee4_p' ) ); ?></td></tr><tr><th scope="row" data-label="<?php echo kuren_college_a( 'th_course' ); ?>"><?php echo esc_html( kuren_college_t( 'fee5_c' ) ); ?></th><td data-label="<?php echo kuren_college_a( 'th_days' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_days' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee5_d' ) ); ?></td><td data-label="<?php echo kuren_college_a( 'th_leave' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_leave' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee5_l' ) ); ?></td><td class="kc-price" data-label="<?php echo kuren_college_a( 'th_price' ); ?>"><?php echo esc_html( kuren_college_t( 'fee5_p' ) ); ?></td></tr><tr><th scope="row" data-label="<?php echo kuren_college_a( 'th_course' ); ?>"><?php echo esc_html( kuren_college_t( 'fee6_c' ) ); ?></th><td data-label="<?php echo kuren_college_a( 'th_days' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_days' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee6_d' ) ); ?></td><td data-label="<?php echo kuren_college_a( 'th_leave' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_leave' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee6_l' ) ); ?></td><td class="kc-price" data-label="<?php echo kuren_college_a( 'th_price' ); ?>"><?php echo esc_html( kuren_college_t( 'fee6_p' ) ); ?></td></tr><tr><th scope="row" data-label="<?php echo kuren_college_a( 'th_course' ); ?>"><?php echo esc_html( kuren_college_t( 'fee7_c' ) ); ?></th><td data-label="<?php echo kuren_college_a( 'th_days' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_days' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee7_d' ) ); ?></td><td data-label="<?php echo kuren_college_a( 'th_leave' ); ?>"><span class="kc-lbl"><?php echo esc_html( kuren_college_t( 'th_leave' ) ); ?>: </span><?php echo esc_html( kuren_college_t( 'fee7_l' ) ); ?></td><td class="kc-price" data-label="<?php echo kuren_college_a( 'th_price' ); ?>"><?php echo esc_html( kuren_college_t( 'fee7_p' ) ); ?></td></tr></tbody></table></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"kc-body kc-small kc-fees__note"} -->
<p class="kc-body kc-small kc-fees__note"><?php echo esc_html( kuren_college_t( 'fees_b0' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-split-sec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-split-sec"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-split kc-split--media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split kc-split--media"><!-- wp:group {"className":"kc-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-photo--32"} -->
<figure class="wp-block-image size-full kc-photo kc-photo--32"><img src="<?php echo kuren_college_img( 'p10-radio-calls.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p10' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'fees_h1' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'fees_b1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'fees_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'fees_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-college kc-college--page","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-college kc-college--page"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-college__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kc-college__grid"><!-- wp:group {"className":"kc-field sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kc-field sp-stagger"><!-- wp:group {"className":"kc-fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fig sp-reveal sp-reveal--up"><!-- wp:html -->
<span class="kc-sq"><svg class="kc-ico" viewBox="0 0 56 56" width="56" height="56" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"><path d="M6 30a11 11 0 0 1 22 0zM3 30h28M17 19v-4"/><path d="M26 44a11 11 0 0 1 22 0zM23 44h28M37 33v-4"/></g></svg></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kc-fig__n sp-count"} -->
<p class="kc-fig__n sp-count"><?php echo esc_html( kuren_college_t( 'fees_f1_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-fig__c"} -->
<p class="kc-fig__c"><?php echo esc_html( kuren_college_t( 'fees_f1_c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fig sp-reveal sp-reveal--up"><!-- wp:html -->
<span class="kc-sq"><svg class="kc-ico" viewBox="0 0 56 56" width="56" height="56" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="2.5"><rect x="8" y="12" width="40" height="36"/><path d="M8 24h40M18 6v10M38 6v10M18 33h6M30 33h6M18 41h6"/></g></svg></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kc-fig__n sp-count"} -->
<p class="kc-fig__n sp-count"><?php echo esc_html( kuren_college_t( 'fees_f2_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-fig__c"} -->
<p class="kc-fig__c"><?php echo esc_html( kuren_college_t( 'fees_f2_c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fig sp-reveal sp-reveal--up"><!-- wp:html -->
<span class="kc-sq"><svg class="kc-ico" viewBox="0 0 56 56" width="56" height="56" aria-hidden="true" focusable="false"><circle cx="28" cy="28" r="19" fill="none" stroke="currentColor" stroke-width="2.5"/><path d="M28 15v13l9 5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="square"/></svg></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kc-fig__n kc-fig__n--time"} -->
<p class="kc-fig__n kc-fig__n--time"><?php echo esc_html( kuren_college_t( 'fees_f3_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-fig__c"} -->
<p class="kc-fig__c"><?php echo esc_html( kuren_college_t( 'fees_f3_c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kc-fig sp-reveal sp-reveal--up"><!-- wp:html -->
<span class="kc-sq"><svg class="kc-ico" viewBox="0 0 56 56" width="56" height="56" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="14" cy="15" r="4.5"/><circle cx="28" cy="15" r="4.5"/><circle cx="42" cy="15" r="4.5"/><circle cx="14" cy="36" r="4.5"/><circle cx="28" cy="36" r="4.5"/><circle cx="42" cy="36" r="4.5"/><path d="M6 28a8 8 0 0 1 16 0M20 28a8 8 0 0 1 16 0M34 28a8 8 0 0 1 16 0M6 50a8 8 0 0 1 16 0M20 50a8 8 0 0 1 16 0M34 50a8 8 0 0 1 16 0"/></g></svg></span>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kc-fig__n sp-count"} -->
<p class="kc-fig__n sp-count"><?php echo esc_html( kuren_college_t( 'fees_f4_n' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-fig__c"} -->
<p class="kc-fig__c"><?php echo esc_html( kuren_college_t( 'fees_f4_c' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-college__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-college__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'fees_h3' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'fees_b3' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"kc-actions"} -->
<div class="wp-block-buttons kc-actions"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo kuren_college_url( '/book/' ); ?>"><?php echo esc_html( kuren_college_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"kc-btn kc-btn--line"} -->
<div class="wp-block-button kc-btn kc-btn--line"><a class="wp-block-button__link wp-element-button" href="<?php echo kuren_college_url( '/courses/' ); ?>"><?php echo esc_html( kuren_college_t( 'cta_courses' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
