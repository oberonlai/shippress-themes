<?php
/**
 * Title: Front: docked briefing bar
 * Slug: keisho-advisors/front-dock
 * Categories: keisho-advisors
 * Inserter: no
 * Viewport Width: 1440
 * Description: A 72px pale bar that sticks to the bottom of the viewport while reading and rests above the close band at the end: a round up-chevron disc, the title with one line, and the Request a briefing pill.
 */
?>
<!-- wp:group {"className":"kd-dock","layout":{"type":"default"}} -->
<div class="wp-block-group kd-dock"><!-- wp:group {"className":"kd-in kd-dock__in","layout":{"type":"default"}} -->
<div class="wp-block-group kd-in kd-dock__in"><!-- wp:html -->
<a class="kd-dock__up" href="#top" aria-label="<?php echo keisho_advisors_a( 'back_to_top' ); ?>"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" focusable="false"><path d="M3 10l5-5 5 5" stroke="currentColor" stroke-width="1.6"/></svg></a>
<!-- /wp:html -->
<!-- wp:group {"className":"kd-dock__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kd-dock__txt"><!-- wp:paragraph {"className":"kd-dock__t"} -->
<p class="kd-dock__t"><?php echo wp_kses_post( keisho_advisors_t( 'k3192f23f' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kd-dock__s"} -->
<p class="kd-dock__s"><?php echo wp_kses_post( keisho_advisors_t( 'k773458b6' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons {"className":"kd-btns"} -->
<div class="wp-block-buttons kd-btns"><!-- wp:button {"className":"kd-btn kd-btn--arrow"} -->
<div class="wp-block-button kd-btn kd-btn--arrow"><a class="wp-block-button__link wp-element-button" href="/briefing/"><?php echo wp_kses_post( keisho_advisors_t( 'k3192f23f' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
