<?php
/**
 * Title: Front: request the sample kit
 * Slug: baitai-desk/front-request
 * Categories: baitai-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Charcoal block with a flat vermilion panel: what you receive and Mara Lindqvist on the left, a white card with the contact form slot (mailto fallback) on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"bd-sec bd-request","layout":{"type":"default"},"anchor":"request"} -->
<section id="request" class="wp-block-group alignfull bd-sec bd-request"><!-- wp:group {"className":"bd-sec__in bd-panel","layout":{"type":"default"}} -->
<div class="wp-block-group bd-sec__in bd-panel"><!-- wp:group {"className":"bd-panel__text","layout":{"type":"default"}} -->
<div class="wp-block-group bd-panel__text"><!-- wp:paragraph {"className":"bd-micro"} -->
<p class="bd-micro"><?php echo wp_kses_post( baitai_desk_t( 'k4238481d' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"bd-h2 bd-rule"} -->
<h2 class="wp-block-heading bd-h2 bd-rule"><?php echo wp_kses_post( baitai_desk_t( 'k2f85d7f9' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"bd-body"} -->
<p class="bd-body"><?php echo wp_kses_post( baitai_desk_t( 'kd563bdec' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"bd-receive"} -->
<ul class="wp-block-list bd-receive"><!-- wp:list-item -->
<li><?php echo wp_kses_post( baitai_desk_t( 'k0cbff686' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( baitai_desk_t( 'k1a242efe' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo wp_kses_post( baitai_desk_t( 'k80e39d1f' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:group {"className":"bd-person","layout":{"type":"default"}} -->
<div class="wp-block-group bd-person"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"bd-person__img"} -->
<figure class="wp-block-image size-full bd-person__img"><img src="<?php echo baitai_desk_img( '13-portrait-mara.webp' ); ?>" alt="<?php echo esc_attr( baitai_desk_t( 'a9676b50b' ) ); ?>"/></figure>
<!-- /wp:image --><!-- wp:paragraph {"className":"bd-person__name"} -->
<p class="bd-person__name"><strong><?php echo wp_kses_post( baitai_desk_t( 'k149d25b5' ) ); ?></strong><br><?php echo wp_kses_post( baitai_desk_t( 'k762d7783' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"bd-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group bd-formcard"><?php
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
<!-- /wp:group --></section>
<!-- /wp:group -->
