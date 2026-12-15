<?php
/**
 * Title: Home: parallax plate
 * Slug: mihari-photograph/front-plate
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: A pull quote above a full-width matted 21:9 plate that drifts inside its fixed mat on scroll (sp-parallax), with its caption line.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mp-sec mp-bandsec","anchor":"plate","layout":{"type":"default"}} -->
<section id="plate" class="wp-block-group alignfull mp-sec mp-bandsec"><!-- wp:group {"className":"mp-in","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in"><!-- wp:heading {"level":2,"className":"mp-quote"} -->
<h2 class="wp-block-heading mp-quote"><?php echo esc_html( mihari_photograph_t( 'pl_quote' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mp-quote__by"} -->
<p class="mp-quote__by"><?php echo esc_html( mihari_photograph_t( 'pl_by' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-bandmat","layout":{"type":"default"}} -->
<div class="wp-block-group mp-bandmat"><!-- wp:group {"className":"mp-band sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group mp-band sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mp-band__img"} -->
<figure class="wp-block-image size-full mp-band__img"><img src="<?php echo mihari_photograph_img( 'band-colonnade.webp' ); ?>" alt="<?php echo mihari_photograph_a( 'alt_p08' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in"><!-- wp:paragraph {"className":"mp-capline"} -->
<p class="mp-capline"><?php echo esc_html( mihari_photograph_t( 'pl_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
