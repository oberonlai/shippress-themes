<?php
/**
 * Title: Home: fee ledger
 * Slug: shitagaki-desk/front-fees
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Six-row fee ledger, name / included / price, full container width; stacks on mobile.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"fees","className":"sd-sec sd-fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull sd-sec sd-fees"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-open sd-open--off","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open sd-open--off"><!-- wp:group {"className":"sd-open__l","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__l"><!-- wp:paragraph {"className":"sd-label"} -->
<p class="sd-label"><?php echo esc_html( shitagaki_desk_t( 'lab_fees' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sd-vt"} -->
<h2 class="wp-block-heading sd-vt"><?php echo esc_html( shitagaki_desk_t( 'ttl_fees' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-open__r","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__r"><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'fees_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<table class="sd-ledger"><thead><tr><th scope="col"><?php echo esc_html( shitagaki_desk_t( 'fees_h1' ) ); ?></th><th scope="col"><?php echo esc_html( shitagaki_desk_t( 'fees_h2' ) ); ?></th><th scope="col" class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fees_h3' ) ); ?></th></tr></thead><tbody><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee1_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee1_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee1_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee2_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee2_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee2_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee3_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee3_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee3_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee4_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee4_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee4_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee5_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee5_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee5_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( shitagaki_desk_t( 'fee6_n' ) ); ?></th><td><?php echo esc_html( shitagaki_desk_t( 'fee6_d' ) ); ?></td><td class="sd-ledger__p"><?php echo esc_html( shitagaki_desk_t( 'fee6_p' ) ); ?></td></tr></tbody></table>
<!-- /wp:html --><!-- wp:paragraph {"className":"sd-body sd-note"} -->
<p class="sd-body sd-note"><?php echo esc_html( shitagaki_desk_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"sd-btns"} -->
<div class="wp-block-buttons sd-btns"><!-- wp:button {"className":"sd-cta"} -->
<div class="wp-block-button sd-cta"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html( shitagaki_desk_t( 'cta_review' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
