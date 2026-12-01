<?php
/**
 * Title: Page: Rates
 * Slug: arata-residences/page-rates
 * Categories: arata-residences
 * Keywords: hotel, crew, page-rates
 * Viewport Width: 1440
 * Inserter: no
 * Description: Rates: page head, four white rate cards with dark pills on a navy ground, the full price table and the rate text.
 */
?>
<!-- wp:group {"className":"ar-pagehead ar-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-pagehead ar-pagehead--plain"><!-- wp:group {"className":"ar-in ar-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-pagehead__in"><!-- wp:heading {"level":1,"className":"ar-h1 ar-h1--page"} -->
<h1 class="wp-block-heading ar-h1 ar-h1--page"><?php echo esc_html( arata_residences_t( 'ci_rates_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-pagehead__lede"} -->
<p class="ar-pagehead__lede"><?php echo esc_html( arata_residences_t( 'ci_rates_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-weeks","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-weeks"><!-- wp:group {"className":"ar-in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in"><!-- wp:heading {"level":2,"className":"ar-h2 ar-h2--light"} -->
<h2 class="wp-block-heading ar-h2 ar-h2--light"><?php echo esc_html( arata_residences_t( 'rates_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-intro ar-intro--light"} -->
<p class="ar-intro ar-intro--light"><?php echo esc_html( arata_residences_t( 'rates_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ar-cards sp-stagger ar-cards--4","layout":{"type":"default"}} -->
<div class="wp-block-group ar-cards sp-stagger ar-cards--4"><!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-card__photo"} -->
<figure class="wp-block-image size-full ar-card__photo"><img src="<?php echo arata_residences_img( 'img-01-room-dusk.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img01' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'rate1_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__price"} -->
<p class="ar-card__price"><?php echo esc_html( arata_residences_t( 'rate1_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'rate1_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'rate1_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-card__photo"} -->
<figure class="wp-block-image size-full ar-card__photo"><img src="<?php echo arata_residences_img( 'img-17-daysleeper.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'rate2_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__price"} -->
<p class="ar-card__price"><?php echo esc_html( arata_residences_t( 'rate2_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'rate2_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'rate2_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-card__photo"} -->
<figure class="wp-block-image size-full ar-card__photo"><img src="<?php echo arata_residences_img( 'img-03-twin-room.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img03' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'rate3_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__price"} -->
<p class="ar-card__price"><?php echo esc_html( arata_residences_t( 'rate3_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'rate3_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'rate3_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-card__photo"} -->
<figure class="wp-block-image size-full ar-card__photo"><img src="<?php echo arata_residences_img( 'img-08-studio.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img08' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'rate4_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__price"} -->
<p class="ar-card__price"><?php echo esc_html( arata_residences_t( 'rate4_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'rate4_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'rate4_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:buttons {"className":"ar-weeks__cta"} -->
<div class="wp-block-buttons ar-weeks__cta"><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="<?php echo arata_residences_url( '/crew-bookings/' ); ?>"><?php echo esc_html( arata_residences_t( 'rates_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-in ar-tablewrap","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-tablewrap"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'tbl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:table {"className":"ar-pricetable"} -->
<figure class="wp-block-table ar-pricetable"><table><thead><tr><th><?php echo esc_html( arata_residences_t( 'tbl_col_item' ) ); ?></th><th><?php echo esc_html( arata_residences_t( 'tbl_col_price' ) ); ?></th></tr></thead><tbody><tr><td><?php echo esc_html( arata_residences_t( 'tbl_r1_i' ) ); ?></td><td><?php echo esc_html( arata_residences_t( 'tbl_r1_p' ) ); ?></td></tr><tr><td><?php echo esc_html( arata_residences_t( 'tbl_r2_i' ) ); ?></td><td><?php echo esc_html( arata_residences_t( 'tbl_r2_p' ) ); ?></td></tr><tr><td><?php echo esc_html( arata_residences_t( 'tbl_r3_i' ) ); ?></td><td><?php echo esc_html( arata_residences_t( 'tbl_r3_p' ) ); ?></td></tr><tr><td><?php echo esc_html( arata_residences_t( 'tbl_r4_i' ) ); ?></td><td><?php echo esc_html( arata_residences_t( 'tbl_r4_p' ) ); ?></td></tr><tr><td><?php echo esc_html( arata_residences_t( 'tbl_r5_i' ) ); ?></td><td><?php echo esc_html( arata_residences_t( 'tbl_r5_p' ) ); ?></td></tr><tr><td><?php echo esc_html( arata_residences_t( 'tbl_r6_i' ) ); ?></td><td><?php echo esc_html( arata_residences_t( 'tbl_r6_p' ) ); ?></td></tr><tr><td><?php echo esc_html( arata_residences_t( 'tbl_r7_i' ) ); ?></td><td><?php echo esc_html( arata_residences_t( 'tbl_r7_p' ) ); ?></td></tr><tr><td><?php echo esc_html( arata_residences_t( 'tbl_r8_i' ) ); ?></td><td><?php echo esc_html( arata_residences_t( 'tbl_r8_p' ) ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"ar-note"} -->
<p class="ar-note"><?php echo esc_html( arata_residences_t( 'tbl_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--pale"><!-- wp:group {"className":"ar-wide ar-trow","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-trow"><!-- wp:group {"className":"ar-trow__h","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__h"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_rates_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-trow__b","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__b"><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rates_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rates_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-wide ar-split","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-split"><!-- wp:group {"className":"ar-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-05-breakfast.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img05' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_rates_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rates_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rates_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--pale"><!-- wp:group {"className":"ar-wide ar-trow","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-trow"><!-- wp:group {"className":"ar-trow__h","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__h"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_rates_s3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-trow__b","layout":{"type":"default"}} -->
<div class="wp-block-group ar-trow__b"><!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rates_s3_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_rates_s3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
