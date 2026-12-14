<?php
/**
 * Title: Page: fees and terms
 * Slug: shitagaki-desk/page-fees
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: The full six-row ledger (name / included / price, stacks on mobile) then payment, cancellations and languages.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-pagehead"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:html -->
<h1 class="sd-name sd-name--inner"><span class="sd-name__l1"><?php echo esc_html( shitagaki_desk_t( 'fe_n1' ) ); ?></span><span class="sd-name__l2"><?php echo esc_html( shitagaki_desk_t( 'fe_n2' ) ); ?></span></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"sd-lead sd-lead--page"} -->
<p class="sd-lead sd-lead--page"><?php echo esc_html( shitagaki_desk_t( 'fe_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:html -->
<figure class="sd-wide"><img src="<?php echo shitagaki_desk_img( 'fees-pencils.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_fees-pencils' ); ?>" width="1200" height="800" loading="lazy"/></figure>
<!-- /wp:html --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-fees","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-fees"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-open sd-open--off","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open sd-open--off"><!-- wp:group {"className":"sd-open__l","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__l"><!-- wp:paragraph {"className":"sd-label"} -->
<p class="sd-label"><?php echo esc_html( shitagaki_desk_t( 'lab_fees' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sd-vt"} -->
<h2 class="wp-block-heading sd-vt"><?php echo esc_html( shitagaki_desk_t( 'ttl_fees' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-open__r","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__r"><!-- wp:html -->
<table class="sd-ledger"><thead><tr><th scope="col"><?php echo esc_html( shitagaki_desk_t( 'fees_h1' ) ); ?></th><th scope="col"><?php echo esc_html( shitagaki_desk_t( 'fees_h2' ) ); ?></th><th scope="col" class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fees_h3' ) ); ?></th></tr></thead><tbody><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee1_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee1_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee1_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee2_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee2_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee2_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee3_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee3_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee3_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee4_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee4_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee4_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee5_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee5_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee5_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee6_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee6_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee6_p' ) ); ?></td></tr></tbody></table>
<!-- /wp:html --><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'fe_s1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'fe_s1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'fe_s2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'fe_s2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'fe_s3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'fe_s3_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'fe_s4_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'fe_s4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-end","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-end"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:buttons {"className":"sd-btns"} -->
<div class="wp-block-buttons sd-btns"><!-- wp:button {"className":"sd-cta"} -->
<div class="wp-block-button sd-cta"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( shitagaki_desk_t( 'cta_review' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
