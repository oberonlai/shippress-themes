<?php
/**
 * Title: Front: problem band, portrait photo and redline comparison
 * Slug: aida-counsel/front-problem
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Full-width hairline band head with a big light word, a label and a five-line topic stack, then a portrait photograph beside two paragraphs and a two-column hairline comparison of what counsel bring and what they need.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-sec ac-problem","anchor":"problem","layout":{"type":"default"}} -->
<section id="problem" class="wp-block-group alignfull ac-sec ac-problem"><!-- wp:group {"className":"ac-band__head","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__head"><!-- wp:heading {"level":2,"fontSize":"band","className":"ac-band__word sp-reveal sp-reveal--mask"} -->
<h2 class="wp-block-heading ac-band__word sp-reveal sp-reveal--mask has-band-font-size"><?php echo esc_html( aida_counsel_t( 'problem_word' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-band__label"} -->
<p class="ac-band__label"><?php echo esc_html( aida_counsel_t( 'problem_label' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-band__intro","layout":{"type":"default"}} -->
<div class="wp-block-group ac-band__intro"><!-- wp:paragraph {"className":"ac-band__lede"} -->
<p class="ac-band__lede"><?php echo esc_html( aida_counsel_t( 'problem_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-band__stack"} -->
<p class="ac-band__stack"><?php echo aida_counsel_lines( 'problem_stack' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-in ac-problem__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-problem__grid"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ac-problem__photo"} -->
<figure class="wp-block-image size-large ac-problem__photo"><img src="<?php echo aida_counsel_img( 'img-02.webp' ); ?>" alt="<?php echo aida_counsel_a( 'alt_img02' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ac-problem__text","layout":{"type":"default"}} -->
<div class="wp-block-group ac-problem__text"><!-- wp:paragraph {"className":"ac-body"} -->
<p class="ac-body"><?php echo esc_html( aida_counsel_t( 'problem_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-body"} -->
<p class="ac-body"><?php echo esc_html( aida_counsel_t( 'problem_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ac-compare sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ac-compare sp-stagger"><!-- wp:group {"className":"ac-compare__col sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-compare__col sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ac-compare__h"} -->
<p class="ac-compare__h"><?php echo esc_html( aida_counsel_t( 'cmp_h1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-compare__row"} -->
<p class="ac-compare__row"><?php echo esc_html( aida_counsel_t( 'cmp_a1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-compare__row"} -->
<p class="ac-compare__row"><?php echo esc_html( aida_counsel_t( 'cmp_a2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-compare__row"} -->
<p class="ac-compare__row"><?php echo esc_html( aida_counsel_t( 'cmp_a3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-compare__row"} -->
<p class="ac-compare__row"><?php echo esc_html( aida_counsel_t( 'cmp_a4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-compare__col ac-compare__col--need sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-compare__col ac-compare__col--need sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ac-compare__h"} -->
<p class="ac-compare__h"><?php echo esc_html( aida_counsel_t( 'cmp_h2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-compare__row"} -->
<p class="ac-compare__row"><?php echo esc_html( aida_counsel_t( 'cmp_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-compare__row"} -->
<p class="ac-compare__row"><?php echo esc_html( aida_counsel_t( 'cmp_b2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-compare__row"} -->
<p class="ac-compare__row"><?php echo esc_html( aida_counsel_t( 'cmp_b3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-compare__row"} -->
<p class="ac-compare__row"><?php echo esc_html( aida_counsel_t( 'cmp_b4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
