<?php
/**
 * Title: How a layover block is booked: tall photo and four prose rows
 * Slug: kumori-layover/block
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: A 4:5 photograph beside four ruled prose rows with navy numerals, then the request button and the terms link.
 */
?>
<!-- wp:group {"anchor":"block","tagName":"section","className":"kl-sec kl-block","layout":{"type":"default"}} -->
<section id="block" class="wp-block-group kl-sec kl-block"><!-- wp:group {"className":"kl-block__in","layout":{"type":"default"}} -->
<div class="wp-block-group kl-block__in"><!-- wp:group {"className":"kl-block__fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-block__fig sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","aspectRatio":"4/5","scale":"cover"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kumori_layover_img( 'p09-block-desk.webp' ); ?>" alt="<?php echo kumori_layover_a( 'alt_p09' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-block__copy","layout":{"type":"default"}} -->
<div class="wp-block-group kl-block__copy"><!-- wp:heading {"level":2,"className":"kl-h2"} -->
<h2 class="wp-block-heading kl-h2"><?php echo esc_html( kumori_layover_t( 'blk_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"kl-steps sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group kl-steps sp-stagger"><!-- wp:group {"className":"kl-step sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-step sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kl-step__n"} -->
<p class="kl-step__n">01</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kl-step__t","layout":{"type":"default"}} -->
<div class="wp-block-group kl-step__t"><!-- wp:paragraph {"className":"kl-step__p"} -->
<p class="kl-step__p"><strong><?php echo esc_html( kumori_layover_t( 's1_l' ) ); ?></strong> <?php echo esc_html( kumori_layover_t( 's1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-step sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-step sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kl-step__n"} -->
<p class="kl-step__n">02</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kl-step__t","layout":{"type":"default"}} -->
<div class="wp-block-group kl-step__t"><!-- wp:paragraph {"className":"kl-step__p"} -->
<p class="kl-step__p"><strong><?php echo esc_html( kumori_layover_t( 's2_l' ) ); ?></strong> <?php echo esc_html( kumori_layover_t( 's2_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-step sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-step sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kl-step__n"} -->
<p class="kl-step__n">03</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kl-step__t","layout":{"type":"default"}} -->
<div class="wp-block-group kl-step__t"><!-- wp:paragraph {"className":"kl-step__p"} -->
<p class="kl-step__p"><strong><?php echo esc_html( kumori_layover_t( 's3_l' ) ); ?></strong> <?php echo esc_html( kumori_layover_t( 's3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-step sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group kl-step sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"kl-step__n"} -->
<p class="kl-step__n">04</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kl-step__t","layout":{"type":"default"}} -->
<div class="wp-block-group kl-step__t"><!-- wp:paragraph {"className":"kl-step__p"} -->
<p class="kl-step__p"><strong><?php echo esc_html( kumori_layover_t( 's4_l' ) ); ?></strong> <?php echo esc_html( kumori_layover_t( 's4_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kl-actions","layout":{"type":"default"}} -->
<div class="wp-block-group kl-actions"><!-- wp:paragraph {"className":"kl-btn"} -->
<p class="kl-btn"><a href="<?php echo esc_url( home_url( '/book-a-block/' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'blk_cta' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kl-textlink"} -->
<p class="kl-textlink"><a href="<?php echo esc_url( home_url( '/crew-rates/#terms' ) ); ?>"><?php echo esc_html( kumori_layover_t( 'blk_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
