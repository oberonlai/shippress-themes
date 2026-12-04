<?php
/**
 * Title: Page: Contact
 * Slug: honshitsu-academy/page-contact
 * Categories: honshitsu-academy
 * Keywords: inner page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Contact page: a plain head, address, hours and reply time on the left, and the contact form slot (with a mailto fallback button) on the right.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ha-phead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-phead"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:paragraph {"className":"ha-eyebrow"} -->
<p class="ha-eyebrow"><?php echo esc_html( honshitsu_academy_t( 'ct_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ha-h1 ha-h1--page"} -->
<h1 class="wp-block-heading ha-h1 ha-h1--page"><?php echo esc_html( honshitsu_academy_t( 'ct_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-phead__lede"} -->
<p class="ha-phead__lede"><?php echo esc_html( honshitsu_academy_t( 'ct_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"ha-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ha-sec"><!-- wp:group {"className":"ha-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ha-wrap"><!-- wp:group {"className":"ha-ct","layout":{"type":"default"}} -->
<div class="wp-block-group ha-ct"><!-- wp:group {"className":"ha-ct__info","layout":{"type":"default"}} -->
<div class="wp-block-group ha-ct__info"><!-- wp:heading {"level":2,"className":"ha-h3"} -->
<h2 class="wp-block-heading ha-h3"><?php echo esc_html( honshitsu_academy_t( 'ct_a_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-prose"} -->
<p class="ha-prose"><?php echo esc_html( honshitsu_academy_t( 'ct_a_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ha-ct__fig"} -->
<figure class="wp-block-image size-full ha-ct__fig"><img src="<?php echo honshitsu_academy_img( 'contact-window.webp' ); ?>" alt="<?php echo honshitsu_academy_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"ha-ct__form ha-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group ha-ct__form ha-formbox"><!-- wp:heading {"level":2,"className":"ha-h3"} -->
<h2 class="wp-block-heading ha-h3"><?php echo esc_html( honshitsu_academy_t( 'ct_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ha-prose ha-prose--sm"} -->
<p class="ha-prose ha-prose--sm"><?php echo esc_html( honshitsu_academy_t( 'ct_form_p' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<a class="wp-element-button ha-mail" href="mailto:<?php echo esc_attr( honshitsu_academy_t( 'email_hello' ) ); ?>?subject=<?php echo esc_attr( rawurlencode( honshitsu_academy_t( 'forms_contact_subject' ) ) ); ?>"><?php echo esc_html( honshitsu_academy_t( 'contact_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
