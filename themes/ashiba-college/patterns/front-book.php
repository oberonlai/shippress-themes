<?php
/**
 * Title: Home: three booking steps in a line beside a photograph
 * Slug: ashiba-college/front-book
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: A photograph with a place chip on the left; on the right three numbered steps in one line, a story quote and an outline pill button.
 */
?>
<!-- wp:group {"className":"ac-sec ac-book","tagName":"section","align":"full","anchor":"book","layout":{"type":"default"}} -->
<section id="book" class="wp-block-group alignfull ac-sec ac-book"><!-- wp:group {"className":"ac-in ac-book__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-book__grid"><!-- wp:group {"className":"ac-book__fig","layout":{"type":"default"}} -->
<div class="wp-block-group ac-book__fig"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ac-photo ac-photo--43"} -->
<figure class="wp-block-image size-full ac-photo ac-photo--43"><img src="<?php echo ashiba_college_img( 'img-13-van-gate.webp' ); ?>" alt="<?php echo ashiba_college_a( 'alt_img13' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ac-place"} -->
<p class="ac-place"><?php echo esc_html( ashiba_college_t( 'book_place' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-book__body","layout":{"type":"default"}} -->
<div class="wp-block-group ac-book__body"><!-- wp:paragraph {"className":"ac-eyebrow"} -->
<p class="ac-eyebrow"><?php echo esc_html( ashiba_college_t( 'book_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'book_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ac-steps sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ac-steps sp-stagger"><!-- wp:group {"className":"ac-step sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-step sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ac-step__n"} -->
<p class="ac-step__n"><?php echo esc_html( ashiba_college_t( 'step1_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-step__t"} -->
<p class="ac-step__t"><?php echo esc_html( ashiba_college_t( 'step1_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-step__d"} -->
<p class="ac-step__d"><?php echo esc_html( ashiba_college_t( 'step1_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-step sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-step sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ac-step__n"} -->
<p class="ac-step__n"><?php echo esc_html( ashiba_college_t( 'step2_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-step__t"} -->
<p class="ac-step__t"><?php echo esc_html( ashiba_college_t( 'step2_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-step__d"} -->
<p class="ac-step__d"><?php echo esc_html( ashiba_college_t( 'step2_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-step sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-step sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ac-step__n"} -->
<p class="ac-step__n"><?php echo esc_html( ashiba_college_t( 'step3_n' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-step__t"} -->
<p class="ac-step__t"><?php echo esc_html( ashiba_college_t( 'step3_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-step__d"} -->
<p class="ac-step__d"><?php echo esc_html( ashiba_college_t( 'step3_d' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-quote","layout":{"type":"default"}} -->
<div class="wp-block-group ac-quote"><!-- wp:paragraph {"className":"ac-quote__t"} -->
<p class="ac-quote__t"><?php echo esc_html( ashiba_college_t( 'quote_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-quote__a"} -->
<p class="ac-quote__a"><?php echo esc_html( ashiba_college_t( 'quote_a' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"ac-pillrow"} -->
<div class="wp-block-buttons ac-pillrow"><!-- wp:button {"className":"ac-pill"} -->
<div class="wp-block-button ac-pill"><a class="wp-block-button__link wp-element-button" href="<?php echo ashiba_college_url( '/group-bookings/' ); ?>"><?php echo esc_html( ashiba_college_t( 'book_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
