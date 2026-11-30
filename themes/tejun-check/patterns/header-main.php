<?php
/**
 * Title: Header: docked white slab
 * Slug: tejun-check/header-main
 * Categories: tejun-check
 * Keywords: checklist, factory, shift, early access
 * Viewport Width: 1440
 * Inserter: no
 * Description: White slab docked at the top with a utility row, the wordmark, one anchor menu and the compact arrow-tab button.
 */
?>
<!-- wp:group {"className":"tj-slab","layout":{"type":"default"}} -->
<div class="wp-block-group tj-slab"><!-- wp:group {"className":"tj-util","layout":{"type":"default"}} -->
<div class="wp-block-group tj-util"><!-- wp:paragraph {"className":"tj-util__t"} -->
<p class="tj-util__t"><?php echo esc_html( tejun_check_t( 'util_pilot' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tj-util__l"} -->
<p class="tj-util__l"><?php echo esc_html( tejun_check_t( 'util_langs' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tj-slab__main","layout":{"type":"default"}} -->
<div class="wp-block-group tj-slab__main"><!-- wp:html -->
<a class="tj-brand" href="<?php echo tejun_check_url( '/' ); ?>"><svg class="tj-mark" viewBox="0 0 22 22" width="22" height="22" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="11" fill="#6E675F"/><path d="M6.6 11.4 9.7 14.4 15.6 8" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="tj-brand__name"><?php echo esc_html( tejun_check_t( 'wm_name' ) ); ?></span></a>
<!-- /wp:html --><!-- wp:navigation {"overlayMenu":"mobile","className":"tj-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:group {"className":"tj-slab__cta","layout":{"type":"default"}} -->
<div class="wp-block-group tj-slab__cta"><!-- wp:html -->
<a class="tj-btn tj-btn--sm" href="<?php echo is_front_page() ? '#early-access' : tejun_check_url( '/early-access/' ); ?>"><span class="tj-btn__label"><?php echo esc_html( tejun_check_t( 'cta' ) ); ?></span><span class="tj-btn__tab" aria-hidden="true"><svg viewBox="0 0 12 12" width="8" height="8" aria-hidden="true" focusable="false"><path d="M4 1.5 8.5 6 4 10.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
