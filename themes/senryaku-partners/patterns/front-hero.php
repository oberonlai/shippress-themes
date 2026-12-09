<?php
/**
 * Title: Front: diagonal-split hero with the firm name across the seam and the booking bar
 * Slug: senryaku-partners/front-hero
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three parallel steep diagonals: the category-map wall at the left, a white band carrying the firm name, and a flat vermilion field with the workshop photograph inset at the right. The name changes colour on the seam. A booking bar with three equal cells and a flush vermilion button overlaps the foot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-hero","anchor":"top","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull sk-hero"><!-- wp:group {"className":"sk-hero__stage","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__stage"><!-- wp:group {"className":"sk-hero__map sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__map sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo senryaku_partners_img( 'img-01.webp' ); ?>" alt="<?php echo senryaku_partners_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-hero__field","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__field"><!-- wp:group {"className":"sk-hero__work sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__work sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo senryaku_partners_img( 'img-02.webp' ); ?>" alt="<?php echo senryaku_partners_a( 'alt_img02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-hero__copy sk-seam sk-seam--ink","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__copy sk-seam sk-seam--ink"><!-- wp:paragraph {"className":"sk-eyebrow"} -->
<p class="sk-eyebrow"><?php echo esc_html( senryaku_partners_t( 'hero_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display","className":"sk-name"} -->
<h1 class="wp-block-heading sk-name has-display-font-size"><span class="sk-name__a"><?php echo esc_html( senryaku_partners_t( 'hero_name_a' ) ); ?></span><span class="sk-name__b"><?php echo esc_html( senryaku_partners_t( 'hero_name_b' ) ); ?></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-lede"} -->
<p class="sk-lede"><?php echo esc_html( senryaku_partners_t( 'hero_lede' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<div class="sk-dots"><span class="sk-dots__d sk-dots__d--on"></span><span class="sk-dots__d"></span><span class="sk-dots__d"></span><span class="sk-dots__n"><?php echo esc_html( senryaku_partners_t( 'hero_counter' ) ); ?></span><a class="sk-dots__p" href="#sprint"><?php echo esc_html( senryaku_partners_t( 'hero_promise' ) ); ?></a><a class="sk-disc" href="#problem" aria-label="<?php echo senryaku_partners_a( 'hero_prev' ); ?>"><svg width="10" height="10" viewBox="0 0 10 10" aria-hidden="true" focusable="false"><path d="M6.5 1.5 3 5l3.5 3.5" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></a><a class="sk-disc" href="#deliverables" aria-label="<?php echo senryaku_partners_a( 'hero_next' ); ?>"><svg width="10" height="10" viewBox="0 0 10 10" aria-hidden="true" focusable="false"><path d="M3.5 1.5 7 5 3.5 8.5" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></a></div>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-seam sk-seam--light","layout":{"type":"default"}} -->
<div class="wp-block-group sk-seam sk-seam--light"><!-- wp:html -->
<span class="sk-seam__gap" aria-hidden="true"></span><p class="sk-name sk-name--dup has-display-font-size" aria-hidden="true"><span class="sk-name__a"><?php echo esc_html( senryaku_partners_t( 'hero_name_a' ) ); ?></span><span class="sk-name__b"><?php echo esc_html( senryaku_partners_t( 'hero_name_b' ) ); ?></span></p>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-book","layout":{"type":"default"}} -->
<div class="wp-block-group sk-book"><!-- wp:group {"className":"sk-book__cell","layout":{"type":"default"}} -->
<div class="wp-block-group sk-book__cell"><!-- wp:paragraph {"className":"sk-book__l"} -->
<p class="sk-book__l"><?php echo esc_html( senryaku_partners_t( 'bar_next_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-book__v"} -->
<p class="sk-book__v"><?php echo esc_html( senryaku_partners_t( 'bar_next_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-book__cell","layout":{"type":"default"}} -->
<div class="wp-block-group sk-book__cell"><!-- wp:paragraph {"className":"sk-book__l"} -->
<p class="sk-book__l"><?php echo esc_html( senryaku_partners_t( 'bar_fmt_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-book__v"} -->
<p class="sk-book__v"><?php echo esc_html( senryaku_partners_t( 'bar_fmt_v' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-book__cell","layout":{"type":"default"}} -->
<div class="wp-block-group sk-book__cell"><!-- wp:paragraph {"className":"sk-book__l"} -->
<p class="sk-book__l"><?php echo esc_html( senryaku_partners_t( 'bar_seats_l' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-book__v"} -->
<p class="sk-book__v"><strong class="sk-book__n"><?php echo esc_html( senryaku_partners_t( 'bar_seats_n' ) ); ?></strong><?php echo esc_html( senryaku_partners_t( 'bar_seats_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"sk-book__btn"} -->
<div class="wp-block-buttons sk-book__btn"><!-- wp:button {"className":"sk-btn-bar"} -->
<div class="wp-block-button sk-btn-bar"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( senryaku_partners_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
