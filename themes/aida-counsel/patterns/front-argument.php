<?php
/**
 * Title: Front: the argument and the founder
 * Slug: aida-counsel/front-argument
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Caps statement in three lines with small connector words (mask rise), two paragraphs and a signature line beside a founder portrait with a docked caption card.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-sec ac-argument","anchor":"argument","layout":{"type":"default"}} -->
<section id="argument" class="wp-block-group alignfull ac-sec ac-argument"><!-- wp:group {"className":"ac-in ac-argument__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-argument__grid"><!-- wp:group {"className":"ac-argument__text","layout":{"type":"default"}} -->
<div class="wp-block-group ac-argument__text"><!-- wp:heading {"level":2,"fontSize":"statement","className":"ac-statement sp-stagger"} -->
<h2 class="wp-block-heading ac-statement sp-stagger has-statement-font-size"><span class="ac-line sp-reveal sp-reveal--mask"><?php echo esc_html( aida_counsel_t( 'arg_1a' ) ); ?> <span class="ac-small"><?php echo esc_html( aida_counsel_t( 'arg_1b' ) ); ?></span></span><span class="ac-line sp-reveal sp-reveal--mask"><?php echo esc_html( aida_counsel_t( 'arg_2a' ) ); ?> <span class="ac-small"><?php echo esc_html( aida_counsel_t( 'arg_2b' ) ); ?></span></span><span class="ac-line sp-reveal sp-reveal--mask"><?php echo esc_html( aida_counsel_t( 'arg_3a' ) ); ?></span></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-body"} -->
<p class="ac-body"><?php echo esc_html( aida_counsel_t( 'arg_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-body"} -->
<p class="ac-body"><?php echo esc_html( aida_counsel_t( 'arg_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-sign"} -->
<p class="ac-sign"><?php echo esc_html( aida_counsel_t( 'arg_sign' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-argument__media","layout":{"type":"default"}} -->
<div class="wp-block-group ac-argument__media"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ac-argument__photo"} -->
<figure class="wp-block-image size-large ac-argument__photo"><img src="<?php echo aida_counsel_img( 'img-10.webp' ); ?>" alt="<?php echo aida_counsel_a( 'alt_img10' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ac-card ac-argument__card","layout":{"type":"default"}} -->
<div class="wp-block-group ac-card ac-argument__card"><!-- wp:paragraph {"className":"ac-micro"} -->
<p class="ac-micro"><?php echo esc_html( aida_counsel_t( 'arg_card_micro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-card__name"} -->
<p class="ac-card__name"><?php echo esc_html( aida_counsel_t( 'arg_card_name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-card__body"} -->
<p class="ac-card__body"><?php echo esc_html( aida_counsel_t( 'arg_card_body' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ac-card__go" href="/about/" aria-label="<?php echo aida_counsel_a( 'arg_card_name' ); ?>"><svg class="ac-arrow" width="40" height="8" viewBox="0 0 40 8" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false"><path d="M0 4h39M35 1l4 3-4 3"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
