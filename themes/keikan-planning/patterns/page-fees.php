<?php
/**
 * Title: Page: fees and process
 * Slug: keikan-planning/page-fees
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Split header with the zoning map photograph, a strip with the request cell, the five-line fees table at full width, the four-step hairline row and cancellation terms.
 */
?>
<!-- wp:group {"className":"kp-ph","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-ph"><!-- wp:group {"className":"kp-ph__text","layout":{"type":"default"}} -->
<div class="wp-block-group kp-ph__text"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fe_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'fe_label_n' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kp-h1 kp-h1--ph"} -->
<h1 class="wp-block-heading kp-h1 kp-h1--ph"><?php echo esc_html( keikan_planning_t( 'fe_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-lede"} -->
<p class="kp-lede"><?php echo esc_html( keikan_planning_t( 'fe_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-ph__photo","layout":{"type":"default"}} -->
<div class="wp-block-group kp-ph__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-ph__fig"} -->
<figure class="wp-block-image size-full kp-ph__fig"><img src="<?php echo keikan_planning_img( 'p07-zoning-map.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p07' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-strip","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kp-strip"><!-- wp:group {"className":"kp-in kp-strip__in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in kp-strip__in"><!-- wp:group {"className":"kp-cell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'fe_s1_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'fe_s1_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'fe_s1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-cell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'fe_s2_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'fe_s2_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'fe_s2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-cell kp-cell--cta","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell kp-cell--cta"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'fe_s3_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'fe_s3_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><a class="kp-stretch" href="<?php echo keikan_planning_url( '/request/' ); ?>"><?php echo esc_html( keikan_planning_t( 'fe_s3_t' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec kp-sec--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec kp-sec--pale"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fe_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_01' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'fe_1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body"} -->
<p class="kp-body"><?php echo esc_html( keikan_planning_t( 'fe_1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body"} -->
<p class="kp-body"><?php echo esc_html( keikan_planning_t( 'fe_1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:table {"className":"kp-fees kp-wide","hasFixedLayout":true} -->
<figure class="wp-block-table kp-fees kp-wide"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( keikan_planning_t( 'fees_th_service' ) ); ?></th><th><?php echo esc_html( keikan_planning_t( 'fees_th_price' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( keikan_planning_t( 'fee1_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keikan_planning_t( 'fee2_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keikan_planning_t( 'fee3_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keikan_planning_t( 'fee4_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keikan_planning_t( 'fee5_s' ) ); ?></td><td class="kp-price"><?php echo esc_html( keikan_planning_t( 'fee5_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fe_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_02' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'fe_2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fe_2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fe_2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-pstrip sp-reveal sp-reveal--up kp-wide","layout":{"type":"default"}} -->
<div class="wp-block-group kp-pstrip sp-reveal sp-reveal--up kp-wide"><!-- wp:group {"className":"kp-pcell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-pcell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'proc1_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'proc1_l' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'proc1_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-pcell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-pcell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'proc2_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'proc2_l' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'proc2_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-pcell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-pcell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'proc3_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'proc3_l' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'proc3_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-pcell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-pcell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'proc4_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'proc4_l' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'proc4_x' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec kp-sec--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec kp-sec--pale"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fe_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_03' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'fe_3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fe_3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fe_3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'fe_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_04' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'fe_4_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fe_4_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'fe_4_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kp-btn-wrap"} -->
<div class="wp-block-buttons kp-btn-wrap"><!-- wp:button {"className":"kp-btn"} -->
<div class="wp-block-button kp-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo keikan_planning_url( '/request/' ); ?>"><?php echo esc_html( keikan_planning_t( 'cta_request' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
