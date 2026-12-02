<?php
/**
 * Title: Inner: start a brief
 * Slug: iroha-identity/inner-brief
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Start a brief page: the brief session and the contact form slot with mailto fallback
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-sec--tight ii-contact","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-sec--tight ii-contact"><!-- wp:group {"className":"ii-wrap ii-split","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap ii-split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2,"className":"ii-h2"} -->
<h2 class="wp-block-heading ii-h2"><?php echo esc_html( iroha_identity_t( 'brief_page_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'brief_page_p1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'brief_page_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group ii-formbox"><!-- wp:heading {"level":3,"className":"ii-letter__h"} -->
<h3 class="wp-block-heading ii-letter__h"><?php echo esc_html( iroha_identity_t( 'brief_page_h3' ) ); ?></h3>
<!-- /wp:heading -->

<?php
ob_start(); ?>
<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip"} -->
<div class="wp-block-button ii-chip"><a class="wp-block-button__link wp-element-button" href="mailto:hello@iroha-identity.example?subject=<?php echo rawurlencode( iroha_identity_t( 'brief_mail_subject' ) ); ?>"><?php echo esc_html( iroha_identity_t( 'brief_mail_label' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
