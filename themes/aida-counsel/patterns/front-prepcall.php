<?php
/**
 * Title: Front: prep call band
 * Slug: aida-counsel/front-prepcall
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Mauve band, the single way in: micro line, caps headline, three lines of text, three ruled facts and the one Book a prep call button, with a 2:1 crop photograph inset at the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-prep","anchor":"prep-call","layout":{"type":"default"}} -->
<section id="prep-call" class="wp-block-group alignfull ac-prep"><!-- wp:group {"className":"ac-prep__text","layout":{"type":"default"}} -->
<div class="wp-block-group ac-prep__text"><!-- wp:paragraph {"className":"ac-micro"} -->
<p class="ac-micro"><?php echo esc_html( aida_counsel_t( 'prep_micro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ac-caps ac-prep__h"} -->
<h2 class="wp-block-heading ac-caps ac-prep__h has-x-large-font-size"><?php echo esc_html( aida_counsel_t( 'prep_1a' ) ); ?> <span class="ac-small"><?php echo esc_html( aida_counsel_t( 'prep_1b' ) ); ?></span> <?php echo esc_html( aida_counsel_t( 'prep_1c' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-body"} -->
<p class="ac-body"><?php echo esc_html( aida_counsel_t( 'prep_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-prep__fact"} -->
<p class="ac-prep__fact"><?php echo esc_html( aida_counsel_t( 'prep_f1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-prep__fact"} -->
<p class="ac-prep__fact"><?php echo esc_html( aida_counsel_t( 'prep_f2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-prep__fact"} -->
<p class="ac-prep__fact"><?php echo esc_html( aida_counsel_t( 'prep_f3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="ac-prep__go"><a class="ac-cta ac-cta--solid" href="/prep-call/"><?php echo esc_html( aida_counsel_t( 'cta_book' ) ); ?><span class="ac-plus" aria-hidden="true">+</span></a></p>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ac-prep__photo"} -->
<figure class="wp-block-image size-large ac-prep__photo"><img src="<?php echo aida_counsel_img( 'img-11.webp' ); ?>" alt="<?php echo aida_counsel_a( 'alt_img11' ); ?>"/></figure>
<!-- /wp:image --></section>
<!-- /wp:group -->
