<?php
/**
 * Title: Template: single note
 * Slug: kikaku-office/tpl-single
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Inserter: no
 * Description: Emerald head with the featured image in a diagonal window, the note text and a booking button.
 */
?>
<!-- wp:group {"className":"kk-head kk-head--post alignfull","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head kk-head--post alignfull"><!-- wp:group {"className":"kk-head__win kk-head__win--post","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__win kk-head__win--post"><!-- wp:post-featured-image {"className":"kk-head__img"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-head__field","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__field"><!-- wp:post-terms {"term":"category","className":"kk-eyebrow"} /-->
<!-- wp:post-title {"level":1,"className":"kk-h1 kk-h1--in"} /-->
<!-- wp:post-date {"className":"kk-lead kk-lead--in"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--post","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--post"><!-- wp:post-content {"layout":{"type":"default"}} /-->
<!-- wp:post-terms {"term":"post_tag","className":"kk-tags"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--c","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--c"><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-sq kk-sq--b kk-sq--cal"} -->
<div class="wp-block-button kk-sq kk-sq--b kk-sq--cal"><a class="wp-block-button__link wp-element-button" href="<?php echo kikaku_office_url( '/working-session/' ); ?>"><?php echo esc_html( kikaku_office_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
