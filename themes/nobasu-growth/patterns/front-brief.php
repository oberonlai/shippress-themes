<?php
/**
 * Title: Home: one brief on deep green-black (second diagonal)
 * Slug: nobasu-growth/front-brief
 * Categories: nobasu-growth
 * Keywords: landing, audit
 * Viewport Width: 1440
 * Description: Deep green-black band with the headline, what a brief contains, the pill and a diagonally cut parallax photo.
 */
?>
<!-- wp:group {"className":"nb-brief","tagName":"section","align":"full","anchor":"brief","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<section id="brief" class="wp-block-group alignfull nb-brief"><!-- wp:group {"className":"nb-in nb-g66 nb-g66--brief","layout":{"type":"default"}} -->
<div class="wp-block-group nb-in nb-g66 nb-g66--brief"><!-- wp:group {"className":"nb-brief__txt","layout":{"type":"default"}} -->
<div class="wp-block-group nb-brief__txt"><!-- wp:paragraph {"className":"nb-chip nb-chip--dark"} -->
<p class="nb-chip nb-chip--dark"><?php echo esc_html( nobasu_growth_t( 'brief_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"nb-h2 nb-h2--brief"} -->
<h2 class="wp-block-heading nb-h2 nb-h2--brief"><?php echo esc_html( nobasu_growth_t( 'brief_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nb-brief__p"} -->
<p class="nb-brief__p"><?php echo esc_html( nobasu_growth_t( 'brief_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"nb-list"} -->
<ul class="wp-block-list nb-list"><!-- wp:list-item -->
<li><?php echo esc_html( nobasu_growth_t( 'brief_l1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( nobasu_growth_t( 'brief_l2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( nobasu_growth_t( 'brief_l3' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:buttons {"className":"nb-btns nb-btns--row"} -->
<div class="wp-block-buttons nb-btns nb-btns--row"><!-- wp:button {"className":"nb-pill"} -->
<div class="wp-block-button nb-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo nobasu_growth_url( '/contact/' ); ?>"><?php echo esc_html( nobasu_growth_t( 'cta' ) ); ?></a></div>
<!-- /wp:button --><!-- wp:button {"className":"nb-pill nb-pill--ghost nb-pill--dark"} -->
<div class="wp-block-button nb-pill nb-pill--ghost nb-pill--dark"><a class="wp-block-button__link wp-element-button" href="#fees"><?php echo esc_html( nobasu_growth_t( 'brief_fees' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"nb-brief__ph","layout":{"type":"default"}} -->
<div class="wp-block-group nb-brief__ph"><!-- wp:group {"className":"nb-brief__clip","layout":{"type":"default"}} -->
<div class="wp-block-group nb-brief__clip"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nb-brief__img sp-parallax"} -->
<figure class="wp-block-image size-full nb-brief__img sp-parallax"><img src="<?php echo nobasu_growth_img( 'p13-table.webp' ); ?>" alt="<?php echo nobasu_growth_a( 'alt_p13' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:html -->
<svg class="nb-sbr nb-sbr--tl" viewBox="0 0 32 24" width="32" height="24" fill="none" stroke="#0B8F62" stroke-width="5" aria-hidden="true" focusable="false"><path d="M2.5 24V2.5H32"/></svg><svg class="nb-sbr nb-sbr--tr" viewBox="0 0 32 24" width="32" height="24" fill="none" stroke="#0B8F62" stroke-width="5" aria-hidden="true" focusable="false"><path d="M2.5 24V2.5H32"/></svg><svg class="nb-sbr nb-sbr--bl" viewBox="0 0 32 24" width="32" height="24" fill="none" stroke="#0B8F62" stroke-width="5" aria-hidden="true" focusable="false"><path d="M2.5 24V2.5H32"/></svg><svg class="nb-sbr nb-sbr--br" viewBox="0 0 32 24" width="32" height="24" fill="none" stroke="#0B8F62" stroke-width="5" aria-hidden="true" focusable="false"><path d="M2.5 24V2.5H32"/></svg>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->