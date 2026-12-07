<?php
/**
 * Title: Home: slate ghost band with a sliding phrase and a quote
 * Slug: nedan-partners/front-ghost
 * Categories: nedan-partners
 * Keywords: pricing, consulting
 * Viewport Width: 1440
 * Description: Full-bleed slate band: a giant ghost phrase slides sideways behind a white quote and its attribution.
 */
?>
<!-- wp:group {"className":"np-ghost","tagName":"section","anchor":"why-publish","align":"full","layout":{"type":"default"}} -->
<section id="why-publish" class="wp-block-group alignfull np-ghost">
<!-- wp:group {"className":"np-marq sp-marquee","layout":{"type":"default"}} -->
<div class="wp-block-group np-marq sp-marquee"><!-- wp:group {"className":"np-marq__run","layout":{"type":"default"}} -->
<div class="wp-block-group np-marq__run"><!-- wp:paragraph -->
<p><?php echo esc_html( nedan_partners_t( 'gh_phrase' ) ); ?> <?php echo esc_html( nedan_partners_t( 'gh_phrase' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-marq__run np-marq__dup","layout":{"type":"default"}} -->
<div class="wp-block-group np-marq__run np-marq__dup"><!-- wp:paragraph -->
<p><?php echo esc_html( nedan_partners_t( 'gh_phrase' ) ); ?> <?php echo esc_html( nedan_partners_t( 'gh_phrase' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"np-wrap np-ghost__fg","layout":{"type":"default"}} -->
<div class="wp-block-group np-wrap np-ghost__fg"><!-- wp:paragraph {"className":"np-eyebrow"} -->
<p class="np-eyebrow"><?php echo esc_html( nedan_partners_t( 'gh_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"np-quote"} -->
<h2 class="wp-block-heading np-quote"><?php echo esc_html( nedan_partners_t( 'gh_quote' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"np-ghost__by"} -->
<p class="np-ghost__by"><?php echo esc_html( nedan_partners_t( 'gh_by' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"np-btns"} -->
<div class="wp-block-buttons np-btns"><!-- wp:button {"className":"np-btn"} -->
<div class="wp-block-button np-btn"><a class="wp-block-button__link wp-element-button" href="<?php echo nedan_partners_url( '/about/' ); ?>"><?php echo esc_html( nedan_partners_t( 'gh_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
