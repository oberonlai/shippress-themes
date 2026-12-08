<?php
/**
 * Title: Page: contact
 * Slug: yobikomi-partners/page-contact
 * Categories: yobikomi-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact page: address, hours and email beside the contact form slot, with the mailto fallback.
 */
?>
<!-- wp:group {"className":"yp-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull yp-pagehead"><!-- wp:group {"className":"yp-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group yp-pagehead__text"><!-- wp:heading {"level":1,"className":"yp-h1"} -->
<h1 class="wp-block-heading yp-h1"><?php echo wp_kses_post( yobikomi_partners_t( 'kbbaff128' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"yp-lead"} -->
<p class="yp-lead"><?php echo wp_kses_post( yobikomi_partners_t( 'k0765f225' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"yp-sec yp-sec--white yp-sec--page","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull yp-sec yp-sec--white yp-sec--page"><!-- wp:group {"className":"yp-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group yp-sec__in"><!-- wp:group {"className":"yp-contactgrid","layout":{"type":"default"}} -->
<div class="wp-block-group yp-contactgrid"><!-- wp:group {"className":"yp-contactgrid__text","layout":{"type":"default"}} -->
<div class="wp-block-group yp-contactgrid__text"><!-- wp:heading {"level":2,"className":"yp-h3 yp-h3--card"} -->
<h2 class="wp-block-heading yp-h3 yp-h3--card"><?php echo wp_kses_post( yobikomi_partners_t( 'k33c649c4' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"yp-body yp-body--slate"} -->
<p class="yp-body yp-body--slate"><?php echo wp_kses_post( yobikomi_partners_t( 'k1f01c918' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"yp-body yp-body--slate"} -->
<p class="yp-body yp-body--slate"><?php echo wp_kses_post( yobikomi_partners_t( 'k8d3ad40e' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"yp-contact__img"} -->
<figure class="wp-block-image size-full yp-contact__img"><img src="<?php echo yobikomi_partners_img( '15-note-coffee.webp' ); ?>" alt="<?php echo esc_attr( yobikomi_partners_t( 'a8e173ac6' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"yp-contactgrid__form","layout":{"type":"default"}} -->
<div class="wp-block-group yp-contactgrid__form"><!-- wp:heading {"level":2,"className":"yp-h3 yp-h3--card"} -->
<h2 class="wp-block-heading yp-h3 yp-h3--card"><?php echo wp_kses_post( yobikomi_partners_t( 'k8a5a2325' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"yp-body yp-body--slate"} -->
<p class="yp-body yp-body--slate"><?php echo wp_kses_post( yobikomi_partners_t( 'k9c26c2be' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"yp-body yp-body--slate"} -->
<p class="yp-body yp-body--slate"><?php echo wp_kses_post( yobikomi_partners_t( 'kd2952da9' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@yobikomi.example?subject=<?php echo rawurlencode( yobikomi_partners_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( yobikomi_partners_t( 'contact_email' ) ); ?></a></div>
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
