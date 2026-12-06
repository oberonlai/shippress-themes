<?php
/**
 * Title: Page: contact
 * Slug: enshu-academy/page-contact
 * Categories: enshu-academy
 * Keywords: incident response, tabletop, fintech, course
 * Viewport Width: 1440
 * Inserter: no
 * Description: Photo head with address, hours and write strip, rows, and the contact form slot with mailto fallback.
 */
?>
<?php
ob_start(); ?>
<!-- wp:buttons {"className":"ea-btns"} -->
<div class="wp-block-buttons ea-btns"><!-- wp:button {"className":"ea-btn"} -->
<div class="wp-block-button ea-btn"><a class="wp-block-button__link wp-element-button" href="mailto:hello@enshu-academy.example?subject=<?php echo rawurlencode( enshu_academy_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( enshu_academy_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ea-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ea-ihead"><!-- wp:group {"className":"ea-ihead__stage","layout":{"type":"default"}} -->
<div class="wp-block-group ea-ihead__stage"><!-- wp:group {"className":"ea-ihead__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ea-ihead__photo sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ea-ihead__fig"} -->
<figure class="wp-block-image size-full ea-ihead__fig"><img src="<?php echo enshu_academy_img( 'img-04.webp' ); ?>" alt="<?php echo enshu_academy_a( 'alt_img04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-ticks ea-ticks--inner ea-ticks--n3","layout":{"type":"default"}} -->
<div class="wp-block-group ea-ticks ea-ticks--inner ea-ticks--n3"><!-- wp:list {"ordered":true,"className":"ea-ticks__list"} -->
<ol class="wp-block-list ea-ticks__list"><!-- wp:list-item -->
<li><a href="#s0"><span><?php echo esc_html( enshu_academy_t( 'p_contact_tk0' ) ); ?></span></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="#s1"><span><?php echo esc_html( enshu_academy_t( 'p_contact_tk1' ) ); ?></span></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="#s2"><span><?php echo esc_html( enshu_academy_t( 'p_contact_tk2' ) ); ?></span></a></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-ihead__text","layout":{"type":"default"}} -->
<div class="wp-block-group ea-ihead__text"><!-- wp:group {"className":"ea-head","layout":{"type":"default"}} -->
<div class="wp-block-group ea-head"><!-- wp:paragraph {"className":"ea-num"} -->
<p class="ea-num"><?php echo esc_html( enshu_academy_t( 'num_09' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ea-word ea-word--page"} -->
<h1 class="wp-block-heading ea-word ea-word--page"><?php echo esc_html( enshu_academy_t( 'p_contact_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-sub ea-sub--intro"} -->
<p class="ea-sub ea-sub--intro"><?php echo esc_html( enshu_academy_t( 'p_contact_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ea-sec ea-isec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ea-sec ea-isec"><!-- wp:group {"className":"ea-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ea-wrap"><!-- wp:group {"anchor":"s0","className":"ea-chrow ea-chrow--fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div id="s0" class="wp-block-group ea-chrow ea-chrow--fig sp-reveal sp-reveal--up"><!-- wp:group {"className":"ea-chrow__l","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__l"><!-- wp:paragraph {"className":"ea-chrow__tick"} -->
<p class="ea-chrow__tick"><?php echo esc_html( enshu_academy_t( 'p_contact_0_k' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-chrow__m","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__m"><!-- wp:heading {"className":"ea-chrow__h"} -->
<h2 class="wp-block-heading ea-chrow__h"><?php echo esc_html( enshu_academy_t( 'p_contact_0_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'p_contact_0_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-chrow__r","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__r"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ea-fringe ea-r-43 "} -->
<figure class="wp-block-image size-full ea-fringe ea-r-43 "><img src="<?php echo enshu_academy_img( 'img-02.webp' ); ?>" alt="<?php echo enshu_academy_a( 'alt_img02' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"s1","className":"ea-chrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div id="s1" class="wp-block-group ea-chrow sp-reveal sp-reveal--up"><!-- wp:group {"className":"ea-chrow__l","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__l"><!-- wp:paragraph {"className":"ea-chrow__tick"} -->
<p class="ea-chrow__tick"><?php echo esc_html( enshu_academy_t( 'p_contact_1_k' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-chrow__m","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__m"><!-- wp:heading {"className":"ea-chrow__h"} -->
<h2 class="wp-block-heading ea-chrow__h"><?php echo esc_html( enshu_academy_t( 'p_contact_1_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'p_contact_1_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"s2","className":"ea-chrow ea-chrow--form","layout":{"type":"default"}} -->
<div id="s2" class="wp-block-group ea-chrow ea-chrow--form"><!-- wp:group {"className":"ea-chrow__l","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__l"><!-- wp:paragraph {"className":"ea-chrow__tick"} -->
<p class="ea-chrow__tick"><?php echo esc_html( enshu_academy_t( 'p_contact_2_k' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-chrow__m","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__m"><!-- wp:heading {"className":"ea-chrow__h"} -->
<h2 class="wp-block-heading ea-chrow__h"><?php echo esc_html( enshu_academy_t( 'p_contact_2_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'p_contact_2_b' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"ea-formslot","layout":{"type":"default"}} -->
<div class="wp-block-group ea-formslot"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"directions","className":"ea-chrow sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div id="directions" class="wp-block-group ea-chrow sp-reveal sp-reveal--up"><!-- wp:group {"className":"ea-chrow__l","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__l"><!-- wp:paragraph {"className":"ea-chrow__tick"} -->
<p class="ea-chrow__tick"><?php echo esc_html( enshu_academy_t( 'p_contact_3_k' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ea-chrow__m","layout":{"type":"default"}} -->
<div class="wp-block-group ea-chrow__m"><!-- wp:heading {"className":"ea-chrow__h"} -->
<h2 class="wp-block-heading ea-chrow__h"><?php echo esc_html( enshu_academy_t( 'p_contact_3_t' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ea-body"} -->
<p class="ea-body"><?php echo esc_html( enshu_academy_t( 'p_contact_3_b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
