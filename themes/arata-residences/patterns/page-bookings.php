<?php
/**
 * Title: Page: Crew bookings
 * Slug: arata-residences/page-bookings
 * Categories: arata-residences
 * Keywords: hotel, crew, page-bookings
 * Viewport Width: 1440
 * Inserter: no
 * Description: Crew bookings: three white cards on navy for enquire, hold and confirm, the three steps in prose, then the enquiry form slot with a mailto fallback.
 */
?>
<?php
ob_start(); ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( arata_residences_t( 'f_email' ) ); ?>?subject=<?php echo rawurlencode( arata_residences_t( 'pg_book_subject' ) ); ?>"><?php echo esc_html( arata_residences_t( 'pg_book_mail' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
?>
<!-- wp:group {"className":"ar-pagehead ar-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-pagehead ar-pagehead--plain"><!-- wp:group {"className":"ar-in ar-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-pagehead__in"><!-- wp:heading {"level":1,"className":"ar-h1 ar-h1--page"} -->
<h1 class="wp-block-heading ar-h1 ar-h1--page"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-pagehead__lede"} -->
<p class="ar-pagehead__lede"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-weeks","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-weeks"><!-- wp:group {"className":"ar-in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in"><!-- wp:heading {"level":2,"className":"ar-h2 ar-h2--light"} -->
<h2 class="wp-block-heading ar-h2 ar-h2--light"><?php echo esc_html( arata_residences_t( 'bk_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-intro ar-intro--light"} -->
<p class="ar-intro ar-intro--light"><?php echo esc_html( arata_residences_t( 'bk_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ar-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ar-cards sp-stagger"><!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up ar-card--plain","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up ar-card--plain"><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'bk1_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'pg_book_s1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'bk1_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up ar-card--plain","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up ar-card--plain"><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'bk2_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'pg_book_s2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'bk2_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up ar-card--plain","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up ar-card--plain"><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'bk3_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'pg_book_s3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'bk3_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-wide ar-split","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-split"><!-- wp:group {"className":"ar-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-09-desk.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img09' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--pale"><!-- wp:group {"className":"ar-wide ar-trow","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-trow"><!-- wp:group {"className":"ar-trow__h","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__h"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-trow__b","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__b"><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-wide ar-split ar-split--rev","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-split ar-split--rev"><!-- wp:group {"className":"ar-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s3_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_crew-bookings_s3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-12-vans.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img12' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--pale"><!-- wp:group {"className":"ar-in ar-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-formwrap"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'bk_form_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-intro"} -->
<p class="ar-intro"><?php echo esc_html( arata_residences_t( 'pg_book_p' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
