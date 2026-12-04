<?php
/**
 * Title: Page: contact
 * Slug: koeage-academy/page-contact
 * Categories: koeage-academy
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Photo head, address, hours and who replies on the left and a white panel with the contact form slot (mailto fallback) on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ka-phead ka-phead--photo","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-phead ka-phead--photo"><!-- wp:group {"className":"ka-cut ka-cut--head","layout":{"type":"default"}} -->
<div class="wp-block-group ka-cut ka-cut--head"><!-- wp:group {"className":"sp-parallax ka-cut__layer","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax ka-cut__layer"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo koeage_academy_img( 'f1.webp' ); ?>" alt="<?php echo koeage_academy_a( 'alt_f1' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ka-phead__in"><!-- wp:group {"className":"ka-phead__copy","layout":{"type":"default"}} -->
<div class="wp-block-group ka-phead__copy"><!-- wp:paragraph {"className":"ka-tab"} -->
<p class="ka-tab"><?php echo esc_html( koeage_academy_t( 'tab_contact' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"ka-h1"} -->
<h1 class="wp-block-heading ka-h1"><?php echo esc_html( koeage_academy_t( 'pg_contact_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ka-lead"} -->
<p class="ka-lead"><?php echo esc_html( koeage_academy_t( 'pg_contact_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"ka-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ka-sec"><!-- wp:group {"className":"ka-wrap ka-split ka-split--contact","layout":{"type":"default"}} -->
<div class="wp-block-group ka-wrap ka-split ka-split--contact"><!-- wp:group {"className":"ka-split__tx","layout":{"type":"default"}} -->
<div class="wp-block-group ka-split__tx"><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left ka-h2--sm"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left ka-h2--sm"><?php echo esc_html( koeage_academy_t( 'contact_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'contact_s1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left ka-h2--sm"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left ka-h2--sm"><?php echo esc_html( koeage_academy_t( 'contact_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( koeage_academy_t( 'contact_s2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ka-panel","layout":{"type":"default"}} -->
<div class="wp-block-group ka-panel"><!-- wp:heading {"level":2,"className":"ka-h2 ka-h2--left ka-panel__title"} -->
<h2 class="wp-block-heading ka-h2 ka-h2--left ka-panel__title"><?php echo esc_html( koeage_academy_t( 'contact_form_h' ) ); ?></h2>
<!-- /wp:heading --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"ka-btns"} -->
<div class="wp-block-buttons ka-btns"><!-- wp:button {"className":"ka-btn ka-btn\u002d\u002dsec"} -->
<div class="wp-block-button ka-btn ka-btn--sec"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( koeage_academy_t( 'email_hello' ) ); ?>?subject=<?php echo rawurlencode( koeage_academy_t( 'contact_subject' ) ); ?>"><?php echo esc_html( koeage_academy_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"ka-formline"} -->
<p class="ka-formline"><?php echo esc_html( koeage_academy_t( 'contact_reply' ) ); ?></p>
<!-- /wp:paragraph -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
