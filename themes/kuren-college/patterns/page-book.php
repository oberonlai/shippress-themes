<?php
/**
 * Title: Page: Book a Place
 * Slug: kuren-college/page-book
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: T1 head, who the yard takes and what to bring in a text column, and an outline frame "Ask for a place" holding the booking form slot with an email fallback.
 */
?>
<!-- wp:group {"className":"kc-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-phead"><!-- wp:group {"className":"kc-phead__photo","layout":{"type":"default"}} -->
<div class="wp-block-group kc-phead__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kc-photo kc-phead__img"} -->
<figure class="wp-block-image size-full kc-photo kc-phead__img"><img src="<?php echo kuren_college_img( 'p18-helmet-rack.webp' ); ?>" alt="<?php echo kuren_college_a( 'alt_p18' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:html -->
<div class="kc-phead__scrim" aria-hidden="true"></div>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="kc-phead__wedge" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"kc-in kc-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-phead__in"><!-- wp:group {"className":"kc-sheet kc-phead__sheet","layout":{"type":"default"}} -->
<div class="wp-block-group kc-sheet kc-phead__sheet"><!-- wp:paragraph {"className":"kc-crumb"} -->
<p class="kc-crumb"><a href="<?php echo kuren_college_url( '/' ); ?>"><?php echo esc_html( kuren_college_t( 'crumb_home' ) ); ?></a> <span aria-hidden="true">/</span> <?php echo esc_html( kuren_college_t( 't_book' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-title {"level":1,"className":"kc-h1 kc-h1--page"} /-->
<!-- wp:paragraph {"className":"kc-lede kc-lede--sheet"} -->
<p class="kc-lede kc-lede--sheet"><?php echo esc_html( kuren_college_t( 'book_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-pad kc-bookpage","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-pad kc-bookpage"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-split kc-split--text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split kc-split--text"><!-- wp:group {"className":"kc-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__text"><!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'book_h0' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'book_b0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h2"} -->
<h2 class="wp-block-heading kc-h2"><?php echo esc_html( kuren_college_t( 'book_h1' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'book_b1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kc-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-split__text"><!-- wp:group {"className":"kc-frame kc-frame--form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-frame kc-frame--form"><!-- wp:paragraph {"className":"kc-card__legend"} -->
<p class="kc-card__legend"><?php echo esc_html( kuren_college_t( 'book_leg' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"className":"kc-h3 kc-h3--sm"} -->
<h2 class="wp-block-heading kc-h3 kc-h3--sm"><?php echo esc_html( kuren_college_t( 'book_h2' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'book_b2' ) ); ?></p>
<!-- /wp:paragraph -->
<?php ob_start(); ?>
<!-- wp:buttons {"className":"kc-actions"} -->
<div class="wp-block-buttons kc-actions"><!-- wp:button {"className":"kc-btn"} -->
<div class="wp-block-button kc-btn"><a class="wp-block-button__link wp-element-button" href="mailto:office@kuren-college.example?subject=<?php echo rawurlencode( kuren_college_t( 'forms_book_subject' ) ); ?>"><?php echo esc_html( kuren_college_t( 'book_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"kc-body kc-small"} -->
<p class="kc-body kc-small"><?php echo esc_html( kuren_college_t( 'forms_book_note' ) ); ?></p>
<!-- /wp:paragraph -->
<?php $kc_fallback = ob_get_clean(); ?>
<!-- wp:group {"className":"kc-form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-form"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $kc_fallback ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
