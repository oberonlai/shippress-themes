<?php
/**
 * Title: Page: Contact
 * Slug: kimeru-academy/page-contact
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Inner page: tag-box head, the studio address and hours, what to include, and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ki-hero ki-hero--inner","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-hero ki-hero--inner"><!-- wp:group {"className":"ki-in ki-in--1248","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1248"><!-- wp:group {"className":"ki-banner ki-banner--head ki-banner--sm","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner ki-banner--head ki-banner--sm"><!-- wp:group {"className":"ki-banner__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner__panel"><!-- wp:paragraph {"className":"ki-kicker"} -->
<p class="ki-kicker"><?php echo esc_html( kimeru_academy_t( 'tpl_news_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ki-h1 ki-h1--head ki-h1--sm"} -->
<h1 class="wp-block-heading ki-h1 ki-h1--head ki-h1--sm"><span class="ki-box"><?php echo esc_html( kimeru_academy_t( 'ct_ha' ) ); ?></span> <span class="ki-box"><?php echo esc_html( kimeru_academy_t( 'ct_hb' ) ); ?><span class="ki-caret" aria-hidden="true"></span></span></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-lede"} -->
<p class="ki-lede"><?php echo esc_html( kimeru_academy_t( 'ct_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-banner__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner__photo sp-parallax"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo kimeru_academy_img( 'img-15.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img15' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ki-sec ki-pg ki-sec--wh ki-contact-pg","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-pg ki-sec--wh ki-contact-pg"><!-- wp:group {"className":"ki-in ki-in--1140 ki-split ki-split--57","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1140 ki-split ki-split--57"><!-- wp:group {"className":"ki-pg__l ki-pg__l--wide","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__l ki-pg__l--wide"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h"} -->
<h2 class="wp-block-heading ki-sh__h has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'ct_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'ct_s1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'ct_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"x-large","className":"ki-sh__h"} -->
<h2 class="wp-block-heading ki-sh__h has-x-large-font-size"><?php echo esc_html( kimeru_academy_t( 'ct_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'ct_s2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-p"} -->
<p class="ki-p"><?php echo esc_html( kimeru_academy_t( 'ct_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-pg__r","layout":{"type":"default"}} -->
<div class="wp-block-group ki-pg__r"><!-- wp:group {"className":"ki-formcard ki-form","layout":{"type":"default"}} -->
<div class="wp-block-group ki-formcard ki-form"><!-- wp:heading {"level":3,"fontSize":"price","className":"ki-formcard__h"} -->
<h3 class="wp-block-heading ki-formcard__h has-price-font-size"><?php echo esc_html( kimeru_academy_t( 'pg_ct_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-small"} -->
<p class="ki-small"><?php echo esc_html( kimeru_academy_t( 'pg_ct_p' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"ki-btns"} -->
<div class="wp-block-buttons ki-btns"><!-- wp:button {"className":"ki-btn"} -->
<div class="wp-block-button ki-btn"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kimeru-academy.example?subject=<?php echo rawurlencode( kimeru_academy_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( kimeru_academy_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
