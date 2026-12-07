<?php
/**
 * Title: Home: split hero with framed photo, copy on charcoal and proof block
 * Slug: sakiyomi-partners/front-hero
 * Categories: sakiyomi-partners
 * Keywords: consulting, account-based marketing
 * Viewport Width: 1440
 * Description: Split hero: a framed photograph of the account wall on the left, charcoal copy on the right, and a proof sentence with a vermilion numeral over twelve invented client wordmarks.
 */
?>
<!-- wp:group {"className":"sk-hero","tagName":"section","anchor":"top","align":"full","layout":{"type":"default"}} -->
<section id="top" class="wp-block-group alignfull sk-hero"><!-- wp:group {"className":"sk-hero__media","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__media"><!-- wp:group {"className":"sk-frame sk-frame--window","layout":{"type":"default"}} -->
<div class="wp-block-group sk-frame sk-frame--window"><!-- wp:group {"className":"sk-hero__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo sakiyomi_partners_img( 'wall-map.webp' ); ?>" alt="<?php echo sakiyomi_partners_a( 'alt_wall' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-hero__copy","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hero__copy"><!-- wp:html -->
<nav class="sk-chips" aria-label="<?php echo sakiyomi_partners_a( 'chips_label' ); ?>"><a href="<?php echo sakiyomi_partners_url( '/#cases' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'chip1' ) ); ?></a><a href="<?php echo sakiyomi_partners_url( '/#cases' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'chip2' ) ); ?></a><a href="<?php echo sakiyomi_partners_url( '/#cases' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'chip3' ) ); ?></a><a href="<?php echo sakiyomi_partners_url( '/#cases' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'chip4' ) ); ?></a></nav>
<!-- /wp:html -->
<!-- wp:heading {"level":1,"className":"sk-h1"} -->
<h1 class="wp-block-heading sk-h1"><?php echo esc_html( sakiyomi_partners_t( 'h1_pre' ) ); ?> <mark class="sk-sweep"><?php echo esc_html( sakiyomi_partners_t( 'h1_sweep' ) ); ?></mark></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-lede"} -->
<p class="sk-lede"><?php echo esc_html( sakiyomi_partners_t( 'lede' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-cta-row","layout":{"type":"default"}} -->
<div class="wp-block-group sk-cta-row"><!-- wp:buttons {"className":"sk-btns"} -->
<div class="wp-block-buttons sk-btns"><!-- wp:button {"className":"sk-cta"} -->
<div class="wp-block-button sk-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo sakiyomi_partners_url( '/#request' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'cta_request' ) ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"sk-textlink"} -->
<p class="sk-textlink"><a href="<?php echo sakiyomi_partners_url( '/#method' ); ?>"><?php echo esc_html( sakiyomi_partners_t( 'cta_sample' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-proof","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-proof"><!-- wp:paragraph {"className":"sk-proof__s"} -->
<p class="sk-proof__s"><?php echo esc_html( sakiyomi_partners_t( 'proof_a' ) ); ?> <span class="sk-num"><?php echo esc_html( sakiyomi_partners_t( 'proof_n' ) ); ?></span> <?php echo esc_html( sakiyomi_partners_t( 'proof_b' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-proof__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-proof__grid"><!-- wp:paragraph {"className":"sk-wm sk-wm--1"} -->
<p class="sk-wm sk-wm--1">PELLISAND</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--2"} -->
<p class="sk-wm sk-wm--2">nordquill</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--3"} -->
<p class="sk-wm sk-wm--3">Ferrowick</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--4"} -->
<p class="sk-wm sk-wm--4">VETMORA</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--5"} -->
<p class="sk-wm sk-wm--5">Quorvel.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--6"} -->
<p class="sk-wm sk-wm--6">Stilbridge</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--7"} -->
<p class="sk-wm sk-wm--7">OXENDALE</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--8"} -->
<p class="sk-wm sk-wm--8">pinecrate</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--9"} -->
<p class="sk-wm sk-wm--9">Velloway</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--10"} -->
<p class="sk-wm sk-wm--10">MARROWFIN</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--11"} -->
<p class="sk-wm sk-wm--11">Cindrel</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-wm sk-wm--12"} -->
<p class="sk-wm sk-wm--12">Abbotsfold Systems</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
