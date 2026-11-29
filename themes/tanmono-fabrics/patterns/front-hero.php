<?php
/**
 * Title: Hero: photo window, name beneath, card row
 * Slug: tanmono-fabrics/front-hero
 * Categories: tanmono-fabrics
 * Viewport Width: 1440
 * Description: First screen: a full-bleed photograph of the cutting table, the wordmark, a descriptor and a Scroll down cue on the plain ground beneath it, then a row of four cloth cards and an all-cloths link.
 */
?>
<!-- wp:group {"tagName":"section","className":"tf-hero","layout":{"type":"default"}} -->
<section class="wp-block-group tf-hero"><!-- wp:group {"className":"tf-hero__window sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group tf-hero__window sp-parallax"><!-- wp:group {"className":"sp-parallax__layer","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax__layer"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p01-cutting-table.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p01' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group tf-hero__text"><!-- wp:heading {"level":1,"className":"tf-h1"} -->
<h1 class="wp-block-heading tf-h1"><?php echo esc_html( tanmono_fabrics_t( 'hero_h1' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-desc"} -->
<p class="tf-desc"><?php echo esc_html( tanmono_fabrics_t( 'hero_desc' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<a class="tf-cue" href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><span><?php echo esc_html( tanmono_fabrics_t( 'hero_cue' ) ); ?></span><?php echo tanmono_fabrics_icon( 'chevron', 'tf-chev' ); ?></a>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-wrap tf-cards","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap tf-cards"><!-- wp:paragraph {"className":"tf-label"} -->
<p class="tf-label"><?php echo esc_html( tanmono_fabrics_t( 'hero_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<ul class="tf-cardrow">
<li class="tf-card"><a class="tf-card__a" href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><span class="tf-card__ph"><img src="<?php echo tanmono_fabrics_img( 'p02-ash-herringbone.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p02' ); ?>" width="1000" height="1000" decoding="async"/><span class="tf-mask tf-mask--sm" aria-hidden="true"><?php echo tanmono_fabrics_icon( 'selvedge', 'tf-glyph' ); ?></span></span><span class="tf-card__tx"><span class="tf-card__n"><?php echo esc_html( tanmono_fabrics_t( 'card1_n' ) ); ?></span><span class="tf-card__s"><?php echo esc_html( tanmono_fabrics_t( 'card1_s' ) ); ?></span><span class="tf-card__p"><?php echo esc_html( tanmono_fabrics_t( 'card1_p' ) ); ?></span></span></a></li>
<li class="tf-card"><a class="tf-card__a" href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><span class="tf-card__ph"><img src="<?php echo tanmono_fabrics_img( 'p03-oatmeal-linen.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p03' ); ?>" width="1000" height="1000" decoding="async"/><span class="tf-mask tf-mask--sm" aria-hidden="true"><?php echo tanmono_fabrics_icon( 'thread', 'tf-glyph' ); ?></span></span><span class="tf-card__tx"><span class="tf-card__n"><?php echo esc_html( tanmono_fabrics_t( 'card2_n' ) ); ?></span><span class="tf-card__s"><?php echo esc_html( tanmono_fabrics_t( 'card2_s' ) ); ?></span><span class="tf-card__p"><?php echo esc_html( tanmono_fabrics_t( 'card2_p' ) ); ?></span></span></a></li>
<li class="tf-card"><a class="tf-card__a" href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><span class="tf-card__ph"><img src="<?php echo tanmono_fabrics_img( 'p04-rose-crepe.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p04' ); ?>" width="1000" height="1000" decoding="async"/><span class="tf-mask tf-mask--sm" aria-hidden="true"><?php echo tanmono_fabrics_icon( 'fold', 'tf-glyph' ); ?></span></span><span class="tf-card__tx"><span class="tf-card__n"><?php echo esc_html( tanmono_fabrics_t( 'card3_n' ) ); ?></span><span class="tf-card__s"><?php echo esc_html( tanmono_fabrics_t( 'card3_s' ) ); ?></span><span class="tf-card__p"><?php echo esc_html( tanmono_fabrics_t( 'card3_p' ) ); ?></span></span></a></li>
<li class="tf-card"><a class="tf-card__a" href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><span class="tf-card__ph"><img src="<?php echo tanmono_fabrics_img( 'p05-blue-stripe.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p05' ); ?>" width="1000" height="1000" decoding="async"/><span class="tf-mask tf-mask--sm" aria-hidden="true"><?php echo tanmono_fabrics_icon( 'stripe', 'tf-glyph' ); ?></span></span><span class="tf-card__tx"><span class="tf-card__n"><?php echo esc_html( tanmono_fabrics_t( 'card4_n' ) ); ?></span><span class="tf-card__s"><?php echo esc_html( tanmono_fabrics_t( 'card4_s' ) ); ?></span><span class="tf-card__p"><?php echo esc_html( tanmono_fabrics_t( 'card4_p' ) ); ?></span></span></a></li>
<li class="tf-card tf-card--all"><a href="<?php echo esc_url( home_url( '/#on-the-table' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'hero_all' ) ); ?></a></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
