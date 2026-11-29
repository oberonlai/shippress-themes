<?php
/**
 * Title: Shuttle band: full-bleed parallax photo with notice card
 * Slug: kumori-layover/band
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: A full-bleed dawn photograph that drifts slowly, with a rounded notice card docked at its top left outside the moving layer.
 */
?>
<!-- wp:group {"tagName":"section","className":"kl-band sp-parallax","layout":{"type":"default"}} -->
<section class="wp-block-group kl-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kl-band__img"} -->
<figure class="wp-block-image size-full kl-band__img"><img src="<?php echo kumori_layover_img( 'p13-shuttle-dawn.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p13' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kl-notice kl-notice--band","layout":{"type":"default"}} -->
<div class="wp-block-group kl-notice kl-notice--band"><!-- wp:html -->
<p class="kl-notice__eyebrow"><span class="kl-dot" aria-hidden="true"></span><?php echo esc_html( kumori_layover_t( 'band_eyebrow' ) ); ?></p>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"className":"kl-notice__title"} -->
<h3 class="wp-block-heading kl-notice__title"><?php echo esc_html( kumori_layover_t( 'band_title' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-notice__text"} -->
<p class="kl-notice__text"><?php echo esc_html( kumori_layover_t( 'band_text' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
