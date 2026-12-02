<?php
/**
 * Title: Header: apply button
 * Slug: miru-academy/head-apply
 * Categories: miru-academy
 * Keywords: academy, analytics, course
 * Viewport Width: 1440
 * Description: Header: apply button
 */
?>
<!-- wp:group {"className":"mi-header__cta","layout":{"type":"default"}} -->
<div class="wp-block-group mi-header__cta"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"mi-headbtn"} -->
<div class="wp-block-button mi-headbtn"><a class="wp-block-button__link wp-element-button" href="<?php echo miru_academy_url( '/apply/' ); ?>"><?php echo esc_html( miru_academy_t( 'head_apply' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
