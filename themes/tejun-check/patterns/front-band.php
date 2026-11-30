<?php
/**
 * Title: Home: parallax floor band
 * Slug: tejun-check/front-band
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Description: Full-width plant floor at dawn that moves slower than the page, with a white caption card on a separate static layer.
 */
?>
<!-- wp:cover {"url":"<?php echo tejun_check_img( 'p09-floor-dawn.webp' ); ?>","dimRatio":0,"minHeight":560,"minHeightUnit":"px","isDark":false,"align":"full","className":"tj-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-light tj-band sp-parallax" style="min-height:560px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="<?php echo esc_attr( tejun_check_t( 'alt_p09' ) ); ?>" src="<?php echo tejun_check_img( 'p09-floor-dawn.webp' ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"tj-band__card","layout":{"type":"default"}} -->
<div class="wp-block-group tj-band__card"><!-- wp:html -->
<p class="tj-slash"><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M2 1 10 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg><span><?php echo esc_html( tejun_check_t( 'band_cap' ) ); ?></span><svg class="tj-slash__s" viewBox="0 0 12 22" width="12" height="22" aria-hidden="true" focusable="false"><path d="M10 1 2 21" stroke="#2A2521" stroke-width="2" stroke-linecap="round"/></svg></p>
<!-- /wp:html --><!-- wp:paragraph {"className":"tj-band__t"} -->
<p class="tj-band__t"><?php echo esc_html( tejun_check_t( 'band_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

