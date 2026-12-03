<?php
/**
 * Title: Inner: contact
 * Slug: iroha-identity/inner-contact
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Contact page: address, hours, how to get there, contact form slot with mailto fallback
 */
?>
<!-- wp:group {"align":"full","className":"ii-pagehead ii-pagehead--intro","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ii-pagehead ii-pagehead--intro"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'eb_contact' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"ii-h1"} -->
<h1 class="wp-block-heading ii-h1"><?php echo esc_html( iroha_identity_t( 'pg_contact_h1' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ii-lead ii-lead--page"} -->
<p class="ii-lead ii-lead--page"><?php echo esc_html( iroha_identity_t( 'pg_contact_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-sec--tight ii-contact","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-sec--tight ii-contact"><!-- wp:group {"className":"ii-wrap ii-split","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap ii-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"ii-passage","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage"><!-- wp:group {"className":"ii-passage__l","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__l"><!-- wp:heading {"level":2,"className":"ii-passage__h"} -->
<h2 class="wp-block-heading ii-passage__h"><?php echo esc_html( iroha_identity_t( 'pg_contact_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-passage__r","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__r"><!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-passage","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage"><!-- wp:group {"className":"ii-passage__l","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__l"><!-- wp:heading {"level":2,"className":"ii-passage__h"} -->
<h2 class="wp-block-heading ii-passage__h"><?php echo esc_html( iroha_identity_t( 'pg_contact_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-passage__r","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__r"><!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_contact_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_contact_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-passage","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage"><!-- wp:group {"className":"ii-passage__l","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__l"><!-- wp:heading {"level":2,"className":"ii-passage__h"} -->
<h2 class="wp-block-heading ii-passage__h"><?php echo esc_html( iroha_identity_t( 'pg_contact_s3_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-passage__r","layout":{"type":"default"}} -->
<div class="wp-block-group ii-passage__r"><!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_contact_s3_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'pg_contact_s3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><a href="mailto:hello@iroha-identity.example">hello@iroha-identity.example</a></p>
<!-- /wp:paragraph -->

<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"ii-fig ii-contact__img"} -->
<figure class="wp-block-image size-full ii-fig ii-contact__img"><img src="<?php echo iroha_identity_img( 'img-17.webp' ); ?>" alt="<?php echo iroha_identity_a( 'alt_img17' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group ii-formbox"><!-- wp:heading {"level":3,"className":"ii-letter__h"} -->
<h3 class="wp-block-heading ii-letter__h"><?php echo esc_html( iroha_identity_t( 'contact_h3' ) ); ?></h3>
<!-- /wp:heading -->

<?php
ob_start(); ?>
<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="mailto:hello@iroha-identity.example?subject=<?php echo rawurlencode( iroha_identity_t( 'contact_mail_subject' ) ); ?>"><?php echo esc_html( iroha_identity_t( 'contact_mail_label' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
