<?php
/**
 * Title: Home: the story
 * Slug: mihari-photograph/front-story
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: People story: a section label and heading at the left, three narrative paragraphs at the right with one matted inset plate and its caption line.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"mp-sec mp-story","anchor":"story","layout":{"type":"default"}} -->
<section id="story" class="wp-block-group alignfull mp-sec mp-story"><!-- wp:group {"className":"mp-in mp-split mp-split--story","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--story"><!-- wp:group {"className":"mp-split__head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__head"><!-- wp:paragraph {"className":"mp-label"} -->
<p class="mp-label"><?php echo esc_html( mihari_photograph_t( 'st_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"className":"mp-h2"} -->
<h2 class="wp-block-heading mp-h2"><?php echo esc_html( mihari_photograph_t( 'st_title' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-split__body sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__body sp-stagger"><!-- wp:paragraph {"className":"mp-prose sp-reveal sp-reveal--up"} -->
<p class="mp-prose sp-reveal sp-reveal--up"><?php echo esc_html( mihari_photograph_t( 'st_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"mp-prose sp-reveal sp-reveal--up"} -->
<p class="mp-prose sp-reveal sp-reveal--up"><?php echo esc_html( mihari_photograph_t( 'st_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mp-fig-wrap sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group mp-fig-wrap sp-reveal sp-reveal--up"><!-- wp:group {"className":"mp-fig mp-fig--wide","layout":{"type":"default"}} -->
<div class="wp-block-group mp-fig mp-fig--wide"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mp-fig__img"} -->
<figure class="wp-block-image size-full mp-fig__img"><img src="<?php echo mihari_photograph_img( 'story-table.webp' ); ?>" alt="<?php echo mihari_photograph_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"mp-capline"} -->
<p class="mp-capline"><?php echo esc_html( mihari_photograph_t( 'st_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"mp-prose sp-reveal sp-reveal--up"} -->
<p class="mp-prose sp-reveal sp-reveal--up"><?php echo esc_html( mihari_photograph_t( 'st_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
