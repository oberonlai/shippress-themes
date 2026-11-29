<?php
/**
 * Title: Home: fixed fees
 * Slug: keisan-actuaries/front-fees
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, fees
 * Viewport Width: 1440
 * Description: Heading, one line of intro, the fixed-fee table and the request button.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"fees","className":"kz-sec kz-fees-sec","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull kz-sec kz-fees-sec"><!-- wp:heading {"level":2,"className":"kz-title"} -->
<h2 class="wp-block-heading kz-title"><?php echo esc_html( keisan_actuaries_t( 'fees_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kz-body kz-fees-intro"} -->
<p class="kz-body kz-fees-intro"><?php echo esc_html( keisan_actuaries_t( 'fees_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"className":"kz-fees"} -->
<figure class="wp-block-table kz-fees"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( keisan_actuaries_t( 'fees_h1' ) ); ?></th><th class="kz-price"><?php echo esc_html( keisan_actuaries_t( 'fees_h2' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( keisan_actuaries_t( 'fee0_n' ) ); ?></td><td class="kz-price"><?php echo esc_html( keisan_actuaries_t( 'fee0_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keisan_actuaries_t( 'fee1_n' ) ); ?></td><td class="kz-price"><?php echo esc_html( keisan_actuaries_t( 'fee1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keisan_actuaries_t( 'fee2_n' ) ); ?></td><td class="kz-price"><?php echo esc_html( keisan_actuaries_t( 'fee2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keisan_actuaries_t( 'fee3_n' ) ); ?></td><td class="kz-price"><?php echo esc_html( keisan_actuaries_t( 'fee3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keisan_actuaries_t( 'fee4_n' ) ); ?></td><td class="kz-price"><?php echo esc_html( keisan_actuaries_t( 'fee4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( keisan_actuaries_t( 'fee5_n' ) ); ?></td><td class="kz-price"><?php echo esc_html( keisan_actuaries_t( 'fee5_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons {"className":"kz-fees__btns"} -->
<div class="wp-block-buttons kz-fees__btns">
<!-- wp:button {"className":"kz-btn kz-btn--chev"} -->
<div class="wp-block-button kz-btn kz-btn--chev"><a class="wp-block-button__link wp-element-button" href="<?php echo keisan_actuaries_url( '/request-a-brief/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'cta' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
