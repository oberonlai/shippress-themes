<?php
/**
 * Title: Front: the repeated booking banner and form
 * Slug: kimeru-academy/front-book
 * Categories: kimeru-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: White block: the second sunflower banner with the tag-box headline, the same docked booking bar and the contact form slot below.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"book","className":"ki-sec ki-book","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ki-sec ki-book" id="book"><!-- wp:group {"className":"ki-in ki-in--1248","layout":{"type":"default"}} -->
<div class="wp-block-group ki-in ki-in--1248"><!-- wp:group {"className":"ki-banner ki-banner--book","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner ki-banner--book"><!-- wp:group {"className":"ki-banner__panel","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner__panel"><!-- wp:heading {"level":2,"fontSize":"xx-large","className":"ki-h1 ki-h1--book"} -->
<h2 class="wp-block-heading ki-h1 ki-h1--book has-xx-large-font-size"><span class="ki-box"><?php echo esc_html( kimeru_academy_t( 'book_a' ) ); ?></span> <span class="ki-box"><?php echo esc_html( kimeru_academy_t( 'book_b' ) ); ?><span class="ki-caret" aria-hidden="true"></span></span></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-lede"} -->
<p class="ki-lede"><?php echo esc_html( kimeru_academy_t( 'book_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ki-facts","layout":{"type":"default"}} -->
<div class="wp-block-group ki-facts"><!-- wp:paragraph -->
<p><?php echo esc_html( kimeru_academy_t( 'book_f1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( kimeru_academy_t( 'book_f2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( kimeru_academy_t( 'book_f3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-banner__photo sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ki-banner__photo sp-parallax"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo kimeru_academy_img( 'img-13.webp' ); ?>" alt="<?php echo kimeru_academy_a( 'alt_img13' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ki-bar ki-bar--book","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar ki-bar--book"><!-- wp:group {"className":"ki-bar__when","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar__when"><!-- wp:paragraph {"className":"ki-bar__label"} -->
<p class="ki-bar__label"><?php echo esc_html( kimeru_academy_t( 'bar_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ki-bar__date"} -->
<p class="ki-bar__date"><time datetime="2027-01-07T17:00:00+01:00"><?php echo esc_html( kimeru_academy_t( 'bar_date' ) ); ?></time></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="ki-countdown" role="group"><span class="ki-tile" data-u="d" aria-hidden="true">06</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_days' ) ); ?></span><span class="ki-tile" data-u="h" aria-hidden="true">14</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_hours' ) ); ?></span><span class="ki-tile" data-u="m" aria-hidden="true">30</span><span class="ki-unit" aria-hidden="true"><?php echo esc_html( kimeru_academy_t( 'cd_min' ) ); ?></span><span class="ki-sr"><?php echo esc_html( kimeru_academy_t( 'cd_sr' ) ); ?></span></div>
<!-- /wp:html --><!-- wp:group {"className":"ki-bar__seat","layout":{"type":"default"}} -->
<div class="wp-block-group ki-bar__seat"><!-- wp:paragraph {"className":"ki-bar__seatline"} -->
<p class="ki-bar__seatline"><?php echo esc_html( kimeru_academy_t( 'bar_seats' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<span class="ki-seatbar" style="--ki-fill:78.6%" aria-hidden="true"><i></i></span>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"ki-bar__cta"} -->
<div class="wp-block-buttons ki-bar__cta"><!-- wp:button {"className":"ki-btn"} -->
<div class="wp-block-button ki-btn"><a class="wp-block-button__link wp-element-button" href="#book"><?php echo esc_html( kimeru_academy_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"anchor":"book-form","className":"ki-formcard ki-form","layout":{"type":"default"}} -->
<div class="wp-block-group ki-formcard ki-form" id="book-form"><!-- wp:heading {"level":3,"fontSize":"price","className":"ki-formcard__h"} -->
<h3 class="wp-block-heading ki-formcard__h has-price-font-size"><?php echo esc_html( kimeru_academy_t( 'book_form_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ki-small"} -->
<p class="ki-small"><?php echo esc_html( kimeru_academy_t( 'book_form_p' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"ki-btns"} -->
<div class="wp-block-buttons ki-btns"><!-- wp:button {"className":"ki-btn"} -->
<div class="wp-block-button ki-btn"><a class="wp-block-button__link wp-element-button" href="mailto:book@kimeru-academy.example?subject=<?php echo rawurlencode( kimeru_academy_t( 'forms_book_subject' ) ); ?>"><?php echo esc_html( kimeru_academy_t( 'forms_book_button' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
