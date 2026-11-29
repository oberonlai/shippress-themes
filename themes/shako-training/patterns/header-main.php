<?php
/**
 * Title: Header: two tiers and pine nav bar
 * Slug: shako-training/header-main
 * Categories: shako-training
 * Keywords: forklift, training, warehouse
 * Viewport Width: 1440
 * Inserter: no
 * Description: Two-tier header: a white tier with the wordmark, utility links, two pills and a working Standard / Large text-size switch, then a full-width pine navigation bar that stays pinned.
 */
?>
<!-- wp:group {"align":"full","className":"sh-top","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sh-top"><!-- wp:group {"className":"sh-top__in","layout":{"type":"default"}} -->
<div class="wp-block-group sh-top__in"><!-- wp:html -->
<a class="sh-brand" href="<?php echo shako_training_url( '/' ); ?>"><svg class="sh-mark" viewBox="0 0 40 40" width="40" height="40" aria-hidden="true" focusable="false"><rect width="40" height="40" fill="#556656"/><path d="M18.5 7h3v26h-3z M13.5 18.5h13v3h-13z" fill="#fff"/></svg><span class="sh-brand__name"><?php echo esc_html( shako_training_t( 'wm_name' ) ); ?></span></a>
<!-- /wp:html -->

<!-- wp:group {"className":"sh-top__right","layout":{"type":"default"}} -->
<div class="wp-block-group sh-top__right"><!-- wp:group {"className":"sh-util","layout":{"type":"default"}} -->
<div class="wp-block-group sh-util"><!-- wp:paragraph {"className":"sh-util__a"} -->
<p class="sh-util__a"><a href="<?php echo shako_training_url( '/schedule/' ); ?>"><?php echo esc_html( shako_training_t( 'util_intakes' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-util__a"} -->
<p class="sh-util__a"><a href="<?php echo shako_training_url( '/employers/' ); ?>"><?php echo esc_html( shako_training_t( 'util_employers' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-util__a"} -->
<p class="sh-util__a"><a href="<?php echo shako_training_url( '/faq/' ); ?>"><?php echo esc_html( shako_training_t( 'util_faq' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"sh-top__btns"} -->
<div class="wp-block-buttons sh-top__btns">
<!-- wp:button {"className":"is-style-outline sh-pill"} -->
<div class="wp-block-button is-style-outline sh-pill"><a class="wp-block-button__link wp-element-button" href="tel:+0001610402711"><?php echo esc_html( shako_training_t( 'cta_call' ) ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"sh-pill sh-pill--solid"} -->
<div class="wp-block-button sh-pill sh-pill--solid"><a class="wp-block-button__link wp-element-button" href="<?php echo shako_training_url( '/book/' ); ?>"><?php echo esc_html( shako_training_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:html -->
<div class="sh-size" role="group" aria-label="<?php echo esc_attr( shako_training_t( 'size_label' ) ); ?>"><input class="sh-size__in" type="radio" name="shako-size" id="shako-size-std" checked><label class="sh-size__lb" for="shako-size-std"><?php echo esc_html( shako_training_t( 'size_std' ) ); ?></label><input class="sh-size__in" type="radio" name="shako-size" id="shako-size-large"><label class="sh-size__lb" for="shako-size-large"><?php echo esc_html( shako_training_t( 'size_large' ) ); ?></label></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"sh-navbar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sh-navbar"><!-- wp:group {"className":"sh-navbar__in","layout":{"type":"default"}} -->
<div class="wp-block-group sh-navbar__in"><!-- wp:navigation {"overlayMenu":"mobile","className":"sh-nav","layout":{"type":"flex","orientation":"horizontal"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
