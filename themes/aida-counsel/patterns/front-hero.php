<?php
/**
 * Title: Front: split hero with stacked caps and timeline
 * Slug: aida-counsel/front-hero
 * Categories: aida-counsel
 * Inserter: no
 * Viewport Width: 1440
 * Description: Split first screen: a low-key grained photograph of a marked contract fills the left 52% (inset, square corners, slow parallax) with a small docked case card; on the near-black right column a micro line, four stacked light caps lines with small connector words, a lede, one text link and a three-stop Mandate, Table, Close timeline at the foot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ac-hero","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull ac-hero"><!-- wp:group {"className":"ac-hero__media","layout":{"type":"default"}} -->
<div class="wp-block-group ac-hero__media"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ac-hero__photo sp-parallax"} -->
<figure class="wp-block-image size-large ac-hero__photo sp-parallax"><img src="<?php echo aida_counsel_img( 'img-01.webp' ); ?>" alt="<?php echo aida_counsel_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"ac-card ac-hero__card","layout":{"type":"default"}} -->
<div class="wp-block-group ac-card ac-hero__card"><!-- wp:paragraph {"className":"ac-micro"} -->
<p class="ac-micro"><?php echo esc_html( aida_counsel_t( 'hero_card_micro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-card__name"} -->
<p class="ac-card__name"><?php echo esc_html( aida_counsel_t( 'hero_card_name' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-card__body"} -->
<p class="ac-card__body"><?php echo esc_html( aida_counsel_t( 'hero_card_body' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="ac-card__go" href="/casebook/#renewal" aria-label="<?php echo aida_counsel_a( 'hero_card_name' ); ?>"><svg class="ac-arrow" width="40" height="8" viewBox="0 0 40 8" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true" focusable="false"><path d="M0 4h39M35 1l4 3-4 3"/></svg></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group ac-hero__text"><!-- wp:paragraph {"className":"ac-micro ac-hero__micro"} -->
<p class="ac-micro ac-hero__micro"><?php echo esc_html( aida_counsel_t( 'hero_micro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display","className":"ac-h1"} -->
<h1 class="wp-block-heading ac-h1 has-display-font-size"><span class="ac-line"><?php echo esc_html( aida_counsel_t( 'h1_1a' ) ); ?> <span class="ac-small"><?php echo esc_html( aida_counsel_t( 'h1_1b' ) ); ?></span></span><span class="ac-line"><?php echo esc_html( aida_counsel_t( 'h1_2a' ) ); ?> <span class="ac-small"><?php echo esc_html( aida_counsel_t( 'h1_2b' ) ); ?></span></span><span class="ac-line"><?php echo esc_html( aida_counsel_t( 'h1_3a' ) ); ?></span><span class="ac-line"><span class="ac-small"><?php echo esc_html( aida_counsel_t( 'h1_4a' ) ); ?></span> <?php echo esc_html( aida_counsel_t( 'h1_4b' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-lede ac-hero__lede"} -->
<p class="ac-lede ac-hero__lede"><?php echo esc_html( aida_counsel_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-textlink ac-hero__link"} -->
<p class="ac-textlink ac-hero__link"><a href="#method"><?php echo esc_html( aida_counsel_t( 'hero_link' ) ); ?> →</a></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ac-timeline","layout":{"type":"default"}} -->
<div class="wp-block-group ac-timeline"><!-- wp:group {"className":"ac-stop ac-stop--1","layout":{"type":"default"}} -->
<div class="wp-block-group ac-stop ac-stop--1"><!-- wp:paragraph {"className":"ac-stop__n"} -->
<p class="ac-stop__n">01</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stop__l"} -->
<p class="ac-stop__l"><?php echo esc_html( aida_counsel_t( 'tl_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stop__t"} -->
<p class="ac-stop__t"><?php echo esc_html( aida_counsel_t( 'tl_1n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-stop ac-stop--2","layout":{"type":"default"}} -->
<div class="wp-block-group ac-stop ac-stop--2"><!-- wp:paragraph {"className":"ac-stop__n"} -->
<p class="ac-stop__n">02</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stop__l"} -->
<p class="ac-stop__l"><?php echo esc_html( aida_counsel_t( 'tl_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stop__t"} -->
<p class="ac-stop__t"><?php echo esc_html( aida_counsel_t( 'tl_2n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-stop ac-stop--3","layout":{"type":"default"}} -->
<div class="wp-block-group ac-stop ac-stop--3"><!-- wp:paragraph {"className":"ac-stop__n"} -->
<p class="ac-stop__n">03</p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stop__l"} -->
<p class="ac-stop__l"><?php echo esc_html( aida_counsel_t( 'tl_3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-stop__t"} -->
<p class="ac-stop__t"><?php echo esc_html( aida_counsel_t( 'tl_3n' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"ac-hero__btn"} -->
<div class="wp-block-buttons ac-hero__btn"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/prep-call/"><?php echo esc_html( aida_counsel_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
