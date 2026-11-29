<?php
/**
 * Title: Between sectors: copy column and tall photo
 * Slug: kumori-layover/between
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: A 668 px copy column with three paragraphs and a 4:5 photograph of key wallets with a one-line caption.
 */
?>
<!-- wp:group {"anchor":"between","tagName":"section","className":"kl-sec kl-between","layout":{"type":"default"}} -->
<section id="between" class="wp-block-group kl-sec kl-between"><!-- wp:group {"className":"kl-between__in","layout":{"type":"default"}} -->
<div class="wp-block-group kl-between__in"><!-- wp:group {"className":"kl-between__copy sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-between__copy sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"kl-h2"} -->
<h2 class="wp-block-heading kl-h2"><?php echo esc_html( kumori_layover_t( 'btw_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-body"} -->
<p class="kl-body"><?php echo esc_html( kumori_layover_t( 'btw_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-body"} -->
<p class="kl-body"><?php echo esc_html( kumori_layover_t( 'btw_p2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-body"} -->
<p class="kl-body"><?php echo esc_html( kumori_layover_t( 'btw_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-between__fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-between__fig sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","aspectRatio":"4/5","scale":"cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kumori_layover_img( 'p04-key-wallets.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p04' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"kl-caption"} -->
<p class="kl-caption"><?php echo esc_html( kumori_layover_t( 'btw_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
