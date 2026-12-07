<?php
/**
 * Title: Page: Contact
 * Slug: baitai-desk/page-contact
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact: address, hours, the form with a mailto fallback, and directions.
 */
?>
<!-- wp:group {"className":"bd-pagehead","layout":{"type":"default"},"tagName":"section","align":"full"} -->
<section class="wp-block-group alignfull bd-pagehead"><!-- wp:group {"className":"bd-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-pagehead__text"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro"><?php echo wp_kses_post( baitai_desk_t( 'k27658e2f' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"bd-h1 bd-h1--inner"} -->
<h1 class="wp-block-heading bd-h1 bd-h1--inner"><?php echo wp_kses_post( baitai_desk_t( 'kbbaff128' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-lead"} -->
<p class="bd-lead"><?php echo wp_kses_post( baitai_desk_t( 'k94247758' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"bd-sec bd-sec--dark bd-contact-sec","layout":{"type":"default"},"anchor":"contact-form"} -->
<section id="contact-form" class="wp-block-group alignfull bd-sec bd-sec--dark bd-contact-sec"><!-- wp:group {"className":"bd-sec__in","layout":{"type":"default"}} -->
<div class="wp-block-group bd-sec__in"><!-- wp:group {"className":"bd-contact","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact"><!-- wp:group {"className":"bd-contact__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact__text"><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule"><?php echo wp_kses_post( baitai_desk_t( 'kce8f0384' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body"><?php echo wp_kses_post( baitai_desk_t( 'k04fbe33f' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body"><?php echo wp_kses_post( baitai_desk_t( 'k1e3ebf08' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule"><?php echo wp_kses_post( baitai_desk_t( 'k2ee88b3c' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body"><?php echo wp_kses_post( baitai_desk_t( 'kbbf568e9' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body"><?php echo wp_kses_post( baitai_desk_t( 'k43aaf531' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bd-figure"} -->
<figure class="wp-block-image size-full bd-figure"><img src="<?php echo baitai_desk_img( '17-desk-team.webp' ); ?>" alt="<?php echo esc_attr( baitai_desk_t( 'accea20ba' ) ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-contact__form","layout":{"type":"default"}} -->
<div class="wp-block-group bd-contact__form"><!-- wp:group {"className":"bd-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group bd-formcard"><!-- wp:heading {"level":2,"className":"bd-h3"} -->
<h2 class="wp-block-heading bd-h3"><?php echo wp_kses_post( baitai_desk_t( 'k685e4bca' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body bd-formcard__note"} -->
<p class="bd-body bd-formcard__note"><?php echo wp_kses_post( baitai_desk_t( 'k165a5424' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:paragraph {"className":"bd-body bd-formcard__note"} -->
<p class="bd-body bd-formcard__note"><?php echo wp_kses_post( baitai_desk_t( 'k0f4cb67f' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"bd-cta"} -->
<div class="wp-block-buttons bd-cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:desk@baitaidesk.example?subject=<?php echo rawurlencode( baitai_desk_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( baitai_desk_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$bd_fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $bd_fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
