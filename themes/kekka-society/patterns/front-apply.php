<?php
/**
 * Title: Home: the single apply band
 * Slug: kekka-society/front-apply
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-width parallax photograph of a congress hall with a white tabbed sheet at the left holding the one coral Apply to join button, and a cropped outline seal ring at the right edge.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"apply","align":"full","className":"kk-apply-wrap","layout":{"type":"default"}} -->
<section id="apply" class="wp-block-group alignfull kk-apply-wrap"><!-- wp:cover {"url":"<?php echo kekka_society_img( 'apply-hall.webp' ); ?>","dimRatio":20,"overlayColor":"navy","minHeight":70,"minHeightUnit":"vh","contentPosition":"center left","isDark":false,"align":"full","className":"kk-apply sp-parallax","alt":"<?php echo kekka_society_a( 'alt_apply' ); ?>"} -->
<div class="wp-block-cover alignfull is-light has-custom-content-position is-position-center-left kk-apply sp-parallax" style="min-height:70vh"><span aria-hidden="true" class="wp-block-cover__background has-navy-background-color has-background-dim-20 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo kekka_society_a( 'alt_apply' ); ?>" src="<?php echo kekka_society_img( 'apply-hall.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:html -->
<svg class="kk-ring" viewBox="0 0 520 520" aria-hidden="true" focusable="false"><circle cx="260" cy="260" r="258"/><circle cx="260" cy="260" r="210"/></svg>
<!-- /wp:html --><!-- wp:group {"className":"kk-apply__in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-apply__in"><!-- wp:group {"className":"kk-sheet kk-sheet--apply","layout":{"type":"default"}} -->
<div class="wp-block-group kk-sheet kk-sheet--apply"><!-- wp:paragraph {"className":"kk-tab"} -->
<p class="kk-tab"><?php echo esc_html( kekka_society_t( 'tab_apply' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kk-h2"} -->
<h2 class="wp-block-heading kk-h2"><?php echo esc_html( kekka_society_t( 'apply_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( kekka_society_t( 'apply_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-steps"} -->
<p class="kk-steps"><?php echo esc_html( kekka_society_t( 'apply_steps' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-btn kk-btn--apply"} -->
<div class="wp-block-button kk-btn kk-btn--apply"><a class="wp-block-button__link wp-element-button" href="/apply/"><?php echo esc_html( kekka_society_t( 'cta_apply3' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></section>
<!-- /wp:group -->
