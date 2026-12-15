<?php
/**
 * Title: Home: parallax photo band with a framed quote
 * Slug: hyoban-partners/front-band
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-bleed briefing-room photograph that drifts slowly behind a still framed sheet holding one client quote.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hp-band sp-parallax","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hp-band__bg"} -->
<figure class="wp-block-image size-full hp-band__bg"><img src="<?php echo hyoban_partners_img( 'window-light-table.webp' ); ?>" alt="<?php echo hyoban_partners_a( 'band_alt' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"hp-in hp-band__fg","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in hp-band__fg"><!-- wp:group {"className":"hp-sheet hp-sheet--quote","layout":{"type":"default"}} -->
<div class="wp-block-group hp-sheet hp-sheet--quote"><!-- wp:paragraph {"className":"hp-quote"} -->
<p class="hp-quote"><?php echo esc_html( hyoban_partners_t( 'band_quote' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-quote__who"} -->
<p class="hp-quote__who"><?php echo esc_html( hyoban_partners_t( 'band_who' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-textlink hp-textlink--ink"} -->
<p class="hp-textlink hp-textlink--ink"><a href="/notes/"><?php echo esc_html( hyoban_partners_t( 'band_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
