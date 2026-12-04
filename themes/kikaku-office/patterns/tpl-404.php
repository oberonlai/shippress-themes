<?php
/**
 * Title: Template: not found
 * Slug: kikaku-office/tpl-404
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Inserter: no
 * Description: Emerald head and one square button home.
 */
?>
<!-- wp:group {"className":"kk-head","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-head"><!-- wp:group {"className":"kk-head__win","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__win"></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-head__field","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__field"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kikaku_office_t( 'th_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--in"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--in"><?php echo esc_html( kikaku_office_t( 'tpl_404_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-lead kk-lead--in"} -->
<p class="kk-lead kk-lead--in"><?php echo esc_html( kikaku_office_t( 'tpl_404_s' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--c"><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-sq kk-sq--b kk-sq--arrow"} -->
<div class="wp-block-button kk-sq kk-sq--b kk-sq--arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo kikaku_office_url( '/' ); ?>"><?php echo esc_html( kikaku_office_t( 'tpl_404_b' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
