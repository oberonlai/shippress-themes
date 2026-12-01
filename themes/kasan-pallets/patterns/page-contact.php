<?php
/**
 * Title: Page: Contact, desk and gates beside the form slot
 * Slug: kasan-pallets/page-contact
 * Categories: kasan-pallets
 * Keywords: pallet pool, depot, landing
 * Viewport Width: 1440
 * Description: Plain panel head, then a white r50 card with desk hours, address and photograph on the left and the contact form slot on the right.
 */
?>
<!-- wp:group {"className":"kp-hero kp-hero--inner kp-hero--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-hero kp-hero--inner kp-hero--plain"><!-- wp:group {"className":"kp-hero__panel","layout":{"type":"default"}} -->
<div class="wp-block-group kp-hero__panel"><!-- wp:group {"className":"kp-hero__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kp-hero__txt"><!-- wp:paragraph {"className":"kp-eyebrow"} -->
<p class="kp-eyebrow"><?php echo esc_html( kasan_pallets_t( 'contact_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kp-h1 kp-h1--inner"} -->
<h1 class="wp-block-heading kp-h1 kp-h1--inner"><?php echo esc_html( kasan_pallets_t( 'contact_h1' ) ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"kp-hero__lead"} -->
<p class="kp-hero__lead"><?php echo esc_html( kasan_pallets_t( 'contact_hlead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-sec kp-sec--tint","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-sec--tint"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-bigcard","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bigcard"><!-- wp:group {"className":"kp-bigcard__cols","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bigcard__cols"><!-- wp:group {"className":"kp-bigcard__txt","layout":{"type":"default"}} -->
<div class="wp-block-group kp-bigcard__txt"><!-- wp:heading {"level":3,"className":"kp-h3"} -->
<h3 class="wp-block-heading kp-h3"><?php echo esc_html( kasan_pallets_t( 'contact_s0_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-p"} -->
<p class="kp-p"><?php echo esc_html( kasan_pallets_t( 'contact_s0_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-p"} -->
<p class="kp-p"><?php echo esc_html( kasan_pallets_t( 'contact_s0_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kp-h3"} -->
<h3 class="wp-block-heading kp-h3"><?php echo esc_html( kasan_pallets_t( 'contact_s1_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-p"} -->
<p class="kp-p"><?php echo esc_html( kasan_pallets_t( 'contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-p"} -->
<p class="kp-p"><?php echo esc_html( kasan_pallets_t( 'contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-bigcard__img"} -->
<figure class="wp-block-image size-full kp-bigcard__img"><img src="<?php echo kasan_pallets_img( 'p05-yard-corner.webp' ); ?>" alt="<?php echo kasan_pallets_a( 'alt_p05' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group kp-formcard"><!-- wp:heading {"level":3,"className":"kp-h3 kp-h3--md"} -->
<h3 class="wp-block-heading kp-h3 kp-h3--md"><?php echo esc_html( kasan_pallets_t( 'contact_form_h' ) ); ?></h3>
<!-- /wp:heading -->
<?php
ob_start(); ?>
<a class="wp-element-button kp-mailbtn" href="mailto:hello@kasan-pallets.example?subject=<?php echo esc_attr( rawurlencode( kasan_pallets_t( 'forms_contact_subject' ) ) ); ?>"><?php echo esc_html( kasan_pallets_t( 'contact_email' ) ); ?></a>
<p class="kp-note"><?php echo esc_html( kasan_pallets_t( 'forms_contact_note' ) ); ?></p>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
<!-- wp:paragraph {"className":"kp-note"} -->
<p class="kp-note"><?php echo esc_html( kasan_pallets_t( 'contact_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-note"} -->
<p class="kp-note"><?php echo esc_html( kasan_pallets_t( 'contact_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
