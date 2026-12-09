<?php
/**
 * Title: Home: pencil before pixels (ink band, plus cards)
 * Slug: zusetsu-studio/front-process-band
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed ink band with a faint parallax photograph, large heading and four dark plus cards.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-band sp-parallax","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-band sp-parallax"><!-- wp:html -->
<div class="sp-parallax__layer zs-band__layer" aria-hidden="true"><img src="<?php echo zusetsu_studio_img( 'p1.webp' ); ?>" alt="" width="1800" height="1012" loading="lazy"/></div>
<!-- /wp:html --><!-- wp:group {"className":"zs-in zs-split zs-split--band","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in zs-split zs-split--band"><!-- wp:group {"className":"zs-band__l sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group zs-band__l sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"fontSize":"xx-large","className":"zs-h2 zs-h2--light"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--light has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'band_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-lead zs-lead--light","fontSize":"lead"} -->
<p class="zs-lead zs-lead--light has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'band_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"zs-btns"} -->
<div class="wp-block-buttons zs-btns"><!-- wp:button {"className":"zs-btn zs-btn--white"} -->
<div class="wp-block-button zs-btn zs-btn--white"><a class="wp-block-button__link wp-element-button" href="/process/"><?php echo esc_html( zusetsu_studio_t( 'band_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"zs-pluses","layout":{"type":"default"}} -->
<div class="wp-block-group zs-pluses"><!-- wp:details {"className":"zs-plus"} -->
<details class="wp-block-details zs-plus"><summary><?php echo esc_html( zusetsu_studio_t( 'band_c1' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'band_b1' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"zs-plus"} -->
<details class="wp-block-details zs-plus"><summary><?php echo esc_html( zusetsu_studio_t( 'band_c2' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'band_b2' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"zs-plus"} -->
<details class="wp-block-details zs-plus"><summary><?php echo esc_html( zusetsu_studio_t( 'band_c3' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'band_b3' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><!-- wp:details {"className":"zs-plus"} -->
<details class="wp-block-details zs-plus"><summary><?php echo esc_html( zusetsu_studio_t( 'band_c4' ) ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( zusetsu_studio_t( 'band_b4' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
