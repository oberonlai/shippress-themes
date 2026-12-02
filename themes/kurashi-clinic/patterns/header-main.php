<?php
/**
 * Title: Header: centred crest and one centred nav of hairline cells
 * Slug: kurashi-clinic/header-main
 * Categories: kurashi-clinic
 * Keywords: clinic, occupational therapy, header, navigation
 * Viewport Width: 1440
 * Inserter: no
 * Description: White 172px header: opening hours left, the centred mark and wordmark, a booking button right; below it the single centred menu of hairline-divided cells with a small sub-label under each word.
 */
?>
<!-- wp:group {"className":"kc-header","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kc-header"><!-- wp:group {"className":"kc-header__top","layout":{"type":"default"}} -->
<div class="wp-block-group kc-header__top"><!-- wp:paragraph {"className":"kc-util"} -->
<p class="kc-util"><?php echo esc_html( kurashi_clinic_t( 'util' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="kc-brand" href="<?php echo kurashi_clinic_url( '/' ); ?>" aria-label="<?php echo kurashi_clinic_a( 'home_label' ); ?>"><svg class="kc-brand__mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false"><rect width="40" height="40" fill="#3A4A55"/><path d="M12 31V9h16v22M12 31h16" fill="none" stroke="#fff" stroke-width="1"/></svg><span class="kc-brand__name"><?php echo esc_html( kurashi_clinic_t( 'wm_name' ) ); ?></span><span class="kc-brand__sub"><?php echo esc_html( kurashi_clinic_t( 'wm_sub' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:paragraph {"className":"kc-book"} -->
<p class="kc-book"><a href="<?php echo kurashi_clinic_url( '/book/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'cta_book' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-header__nav","layout":{"type":"default"}} -->
<div class="wp-block-group kc-header__nav"><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"base","overlayTextColor":"ink","className":"kc-nav","layout":{"type":"flex","orientation":"horizontal","justifyContent":"center"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
