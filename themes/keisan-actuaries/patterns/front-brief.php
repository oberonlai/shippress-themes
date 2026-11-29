<?php
/**
 * Title: Home: what a brief contains (plum wedge band)
 * Slug: keisan-actuaries/front-brief
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, brief
 * Viewport Width: 1440
 * Description: Paragraph and button on the ground above a rising plum band, a framed photo crossing the slant with three step labels, a two-size white statement set lower right and the five parts of a brief.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"brief","className":"kz-brief","layout":{"type":"default"}} -->
<section id="brief" class="wp-block-group alignfull kz-brief"><!-- wp:group {"className":"kz-brief__head","layout":{"type":"default"}} -->
<div class="wp-block-group kz-brief__head"><!-- wp:group {"className":"kz-brief__lead","layout":{"type":"default"}} -->
<div class="wp-block-group kz-brief__lead"><!-- wp:paragraph {"className":"kz-eyebrow"} -->
<p class="kz-eyebrow"><?php echo esc_html( keisan_actuaries_t( 'brief_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-body"} -->
<p class="kz-body"><?php echo esc_html( keisan_actuaries_t( 'brief_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"kz-brief__btns"} -->
<div class="wp-block-buttons kz-brief__btns">
<!-- wp:button {"className":"kz-btn kz-btn--chev"} -->
<div class="wp-block-button kz-btn kz-btn--chev"><a class="wp-block-button__link wp-element-button" href="<?php echo keisan_actuaries_url( '/request-a-brief/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'cta' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-brief__fig","layout":{"type":"default"}} -->
<div class="wp-block-group kz-brief__fig"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kz-frame"} -->
<figure class="wp-block-image size-full kz-frame"><img src="<?php echo keisan_actuaries_img( 'loss-triangle.webp' ); ?>" alt="<?php echo esc_attr( keisan_actuaries_t( 'alt_triangle' ) ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"kz-pills","layout":{"type":"default"}} -->
<div class="wp-block-group kz-pills"><!-- wp:paragraph {"className":"kz-pill"} -->
<p class="kz-pill"><span class="kz-pill__n">1</span> <?php echo esc_html( keisan_actuaries_t( 'pill1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-pill"} -->
<p class="kz-pill"><span class="kz-pill__n">2</span> <?php echo esc_html( keisan_actuaries_t( 'pill2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-pill"} -->
<p class="kz-pill"><span class="kz-pill__n">3</span> <?php echo esc_html( keisan_actuaries_t( 'pill3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-brief__band","layout":{"type":"default"}} -->
<div class="wp-block-group kz-brief__band"><!-- wp:group {"className":"kz-brief__bg","layout":{"type":"default"}} -->
<div class="wp-block-group kz-brief__bg" aria-hidden="true"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-brief__in","layout":{"type":"default"}} -->
<div class="wp-block-group kz-brief__in"><!-- wp:list {"className":"kz-parts"} -->
<ul class="wp-block-list kz-parts"><!-- wp:list-item -->
<li><strong><?php echo esc_html( keisan_actuaries_t( 'brief_i1_h' ) ); ?></strong> <?php echo esc_html( keisan_actuaries_t( 'brief_i1_t' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html( keisan_actuaries_t( 'brief_i2_h' ) ); ?></strong> <?php echo esc_html( keisan_actuaries_t( 'brief_i2_t' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html( keisan_actuaries_t( 'brief_i3_h' ) ); ?></strong> <?php echo esc_html( keisan_actuaries_t( 'brief_i3_t' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html( keisan_actuaries_t( 'brief_i4_h' ) ); ?></strong> <?php echo esc_html( keisan_actuaries_t( 'brief_i4_t' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html( keisan_actuaries_t( 'brief_i5_h' ) ); ?></strong> <?php echo esc_html( keisan_actuaries_t( 'brief_i5_t' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":2,"className":"kz-statement sp-reveal sp-reveal--up"} -->
<h2 class="wp-block-heading kz-statement sp-reveal sp-reveal--up"><span class="kz-c"><?php echo esc_html( keisan_actuaries_t( 'st_1' ) ); ?></span> <span class="kz-k"><?php echo esc_html( keisan_actuaries_t( 'st_k1' ) ); ?></span> <span class="kz-c"><?php echo esc_html( keisan_actuaries_t( 'st_2' ) ); ?></span> <span class="kz-k"><?php echo esc_html( keisan_actuaries_t( 'st_k2' ) ); ?></span> <span class="kz-c"><?php echo esc_html( keisan_actuaries_t( 'st_3' ) ); ?></span> <span class="kz-k"><?php echo esc_html( keisan_actuaries_t( 'st_k3' ) ); ?></span> <span class="kz-c"><?php echo esc_html( keisan_actuaries_t( 'st_4' ) ); ?></span></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
