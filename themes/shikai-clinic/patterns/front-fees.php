<?php
/**
 * Title: Fees: six prices
 * Slug: shikai-clinic/front-fees
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Description: A large light title over a hairline, the six-item fee table, the notes and two pills.
 */
?>
<!-- wp:group {"className":"sk-sec sk-sec--fees","tagName":"section","align":"full","anchor":"fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull sk-sec sk-sec--fees"><!-- wp:group {"className":"sk-box","layout":{"type":"default"}} -->
<div class="wp-block-group sk-box"><!-- wp:heading {"level":2,"className":"sk-title sk-title--rule"} -->
<h2 class="wp-block-heading sk-title sk-title--rule"><?php echo esc_html( shikai_clinic_t( 'fees_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:table {"className":"sk-fees","hasFixedLayout":true} -->
<figure class="wp-block-table sk-fees"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( shikai_clinic_t( 'fee_h_item' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'fee_h_price' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( shikai_clinic_t( 'fee1_i' ) ); ?></td><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'fee_price' ) ); ?></span>€180</td></tr><tr><td><?php echo esc_html( shikai_clinic_t( 'fee2_i' ) ); ?></td><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'fee_price' ) ); ?></span>€85</td></tr><tr><td><?php echo esc_html( shikai_clinic_t( 'fee3_i' ) ); ?></td><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'fee_price' ) ); ?></span>€110</td></tr><tr><td><?php echo esc_html( shikai_clinic_t( 'fee4_i' ) ); ?></td><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'fee_price' ) ); ?></span>€90</td></tr><tr><td><?php echo esc_html( shikai_clinic_t( 'fee5_i' ) ); ?></td><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'fee_price' ) ); ?></span>€65</td></tr><tr><td><?php echo esc_html( shikai_clinic_t( 'fee6_i' ) ); ?></td><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'fee_price' ) ); ?></span>€95</td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"sk-fees__note"} -->
<p class="sk-fees__note"><?php echo esc_html( shikai_clinic_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sk-btnrow","layout":{"type":"default"}} -->
<div class="wp-block-group sk-btnrow"><!-- wp:buttons {"className":"sk-btns"} -->
<div class="wp-block-buttons sk-btns"><!-- wp:button {"className":"sk-pill sk-pill--fill"} -->
<div class="wp-block-button sk-pill sk-pill--fill"><a class="wp-block-button__link wp-element-button" href="<?php echo shikai_clinic_url( '/book/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fees_b1' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:buttons {"className":"sk-btns"} -->
<div class="wp-block-buttons sk-btns"><!-- wp:button {"className":"sk-pill"} -->
<div class="wp-block-button sk-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo shikai_clinic_url( '/fees/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fees_b2' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
