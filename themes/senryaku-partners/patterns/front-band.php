<?php
/**
 * Title: Front: the promise band (parallax photograph, label and query bar)
 * Slug: senryaku-partners/front-band
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed bright workshop photograph drifting with the scroll; on top, in flow, a white label block with the promise line and the query-bar call to action. No text sits directly on the photograph.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-band sp-parallax","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-band__img"} -->
<figure class="wp-block-image size-full sk-band__img"><img src="<?php echo senryaku_partners_img( 'img-09.webp' ); ?>" alt="<?php echo senryaku_partners_a( 'alt_img09' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sk-band__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-band__in"><!-- wp:heading {"level":2,"className":"sk-band__label"} -->
<h2 class="wp-block-heading sk-band__label"><?php echo esc_html( senryaku_partners_t( 'band_h_a' ) ); ?><span class="sk-red"><?php echo esc_html( senryaku_partners_t( 'band_h_b' ) ); ?></span></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-qbar","layout":{"type":"default"}} -->
<div class="wp-block-group sk-qbar"><!-- wp:html -->
<svg class="sk-qbar__g" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="1" y="1" width="18" height="18"/><path d="M13 1 7 19"/></svg>
<!-- /wp:html --><!-- wp:paragraph {"className":"sk-qbar__t"} -->
<p class="sk-qbar__t"><?php echo esc_html( senryaku_partners_t( 'band_bar' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"sk-qbar__btn"} -->
<div class="wp-block-buttons sk-qbar__btn"><!-- wp:button {"className":"sk-btn-bar"} -->
<div class="wp-block-button sk-btn-bar"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( senryaku_partners_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
