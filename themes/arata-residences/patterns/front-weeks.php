<?php
/**
 * Title: Home: open weeks, three white cards with dark pill labels on navy
 * Slug: arata-residences/front-weeks
 * Categories: arata-residences
 * Keywords: hotel, crew, availability, open weeks
 * Viewport Width: 1440
 * Description: A navy band with three white cards, each with a photograph and a fully rounded dark pill that overlaps the photograph's bottom edge, then one amber button.
 */
?>
<!-- wp:group {"className":"ar-weeks","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section id="open-weeks" class="wp-block-group alignfull ar-weeks"><!-- wp:group {"className":"ar-in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in"><!-- wp:heading {"level":2,"className":"ar-h2 ar-h2--light"} -->
<h2 class="wp-block-heading ar-h2 ar-h2--light"><?php echo esc_html( arata_residences_t( 'weeks_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ar-intro ar-intro--light"} -->
<p class="ar-intro ar-intro--light"><?php echo esc_html( arata_residences_t( 'weeks_intro' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ar-cards sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ar-cards sp-stagger">
<!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-card__photo"} -->
<figure class="wp-block-image size-full ar-card__photo"><img src="<?php echo arata_residences_img( 'img-03-twin-room.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img03' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'wk1_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'wk1_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'wk_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-card__photo"} -->
<figure class="wp-block-image size-full ar-card__photo"><img src="<?php echo arata_residences_img( 'img-04-laundry.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img04' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'wk2_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'wk2_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'wk_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ar-card sp-reveal sp-reveal--up"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-card__photo"} -->
<figure class="wp-block-image size-full ar-card__photo"><img src="<?php echo arata_residences_img( 'img-05-breakfast.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img05' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"ar-pill"} -->
<p class="ar-pill"><?php echo esc_html( arata_residences_t( 'wk3_pill' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__copy"} -->
<p class="ar-card__copy"><?php echo esc_html( arata_residences_t( 'wk3_copy' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ar-card__note"} -->
<p class="ar-card__note"><?php echo esc_html( arata_residences_t( 'wk_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --><!-- wp:buttons {"className":"ar-weeks__cta"} -->
<div class="wp-block-buttons ar-weeks__cta"><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="#reserve"><?php echo esc_html( arata_residences_t( 'weeks_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
