<?php
/**
 * Title: Page: book a site walk
 * Slug: kukan-studio/page-book
 * Categories: kukan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Book a site walk: booking info, photograph and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--violet kk-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--violet kk-phead"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kukan_studio_t( 'p_book_eyebrow' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--page"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--page"><?php echo esc_html( kukan_studio_t( 'p_book_title' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kk-lead"} -->
<p class="kk-lead"><?php echo esc_html( kukan_studio_t( 'p_book_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"kk-sec kk-sec--paper kk-sec--page","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-sec kk-sec--paper kk-sec--page"><!-- wp:group {"className":"kk-in kk-split","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-split"><!-- wp:group {"className":"kk-split__t","layout":{"type":"default"}} -->
<div class="wp-block-group kk-split__t"><!-- wp:paragraph {"className":"kk-prose"} -->
<p class="kk-prose"><?php echo esc_html( kukan_studio_t( 'book_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-prose"} -->
<p class="kk-prose"><?php echo esc_html( kukan_studio_t( 'book_addr' ) ); ?><br><?php echo esc_html( kukan_studio_t( 'book_hours' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kk-prose"} -->
<p class="kk-prose"><?php echo esc_html( kukan_studio_t( 'book_bring' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<div class="wp-block-buttons kk-btns"><div class="wp-block-button kk-btn kk-btn--violet"><a class="wp-element-button" href="mailto:walk@kukan-studio.example?subject=<?php echo rawurlencode( kukan_studio_t( 'forms_booking_subject' ) ); ?>"><?php echo esc_html( kukan_studio_t( 'contact_email' ) ); ?></a></div></div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --><!-- wp:group {"className":"kk-split__f","layout":{"type":"default"}} -->
<div class="wp-block-group kk-split__f"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kk-split__fig sp-reveal sp-reveal--wipe"} -->
<figure class="wp-block-image size-full kk-split__fig sp-reveal sp-reveal--wipe"><img src="<?php echo kukan_studio_img( 'hero-fitting-corridor.webp' ); ?>" alt="<?php echo kukan_studio_a( 'alt_p04' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
