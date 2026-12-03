<?php
/**
 * Title: Footer: stacked lowercase nav and newsletter
 * Slug: iroha-identity/foot-main
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Footer on ink with the stacked lowercase navigation and the Margin Notes slot
 */
?>
<!-- wp:group {"align":"full","className":"ii-foot","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull ii-foot"><!-- wp:group {"className":"ii-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap"><!-- wp:group {"className":"ii-foot__top","layout":{"type":"default"}} -->
<div class="wp-block-group ii-foot__top"><!-- wp:paragraph {"className":"ii-foot__mark"} -->
<p class="ii-foot__mark"><a href="<?php echo iroha_identity_url( '/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_mark' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__copy"} -->
<p class="ii-foot__copy"><?php echo esc_html( iroha_identity_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-foot__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ii-foot__grid"><!-- wp:group {"className":"ii-foot__col","layout":{"type":"default"}} -->
<div class="wp-block-group ii-foot__col"><!-- wp:paragraph {"className":"ii-foot__blurb"} -->
<p class="ii-foot__blurb"><?php echo esc_html( iroha_identity_t( 'foot_blurb' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__p"} -->
<p class="ii-foot__p"><?php echo esc_html( iroha_identity_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__p"} -->
<p class="ii-foot__p"><a href="mailto:hello@iroha-identity.example">hello@iroha-identity.example</a></p>
<!-- /wp:paragraph -->

<?php if ( ! is_front_page() ) : ?>
<!-- wp:group {"className":"ii-foot__letter ii-dark","layout":{"type":"default"}} -->
<div class="wp-block-group ii-foot__letter ii-dark"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'foot_letter' ) ); ?></p>
<!-- /wp:paragraph -->

<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@iroha-identity.example', 'label' => iroha_identity_t( 'forms_email' ), 'submit' => iroha_identity_t( 'forms_subscribe' ), 'notice' => iroha_identity_t( 'forms_mail_notice' ), 'subject' => iroha_identity_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group -->
<?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-foot__col ii-foot__col--nav","layout":{"type":"default"}} -->
<div class="wp-block-group ii-foot__col ii-foot__col--nav"><!-- wp:paragraph {"className":"ii-foot__nav"} -->
<p class="ii-foot__nav"><a href="<?php echo iroha_identity_url( '/work/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_nav_work' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__nav"} -->
<p class="ii-foot__nav"><a href="<?php echo iroha_identity_url( '/services/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_nav_services' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__nav"} -->
<p class="ii-foot__nav"><a href="<?php echo iroha_identity_url( '/process/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_nav_process' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__nav"} -->
<p class="ii-foot__nav"><a href="<?php echo iroha_identity_url( '/studio/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_nav_studio' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__nav"} -->
<p class="ii-foot__nav"><a href="<?php echo iroha_identity_url( '/people/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_nav_people' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__nav"} -->
<p class="ii-foot__nav"><a href="<?php echo iroha_identity_url( '/journal/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_nav_journal' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-foot__small"} -->
<p class="ii-foot__small"><a href="<?php echo iroha_identity_url( '/faq/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_faq' ) ); ?></a> · <a href="<?php echo iroha_identity_url( '/contact/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_contact' ) ); ?></a> · <a href="<?php echo iroha_identity_url( '/newsletter/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_newsletter' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip ii-chip--light"} -->
<div class="wp-block-button ii-chip ii-chip--light"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/start-a-brief/' ); ?>"><?php echo esc_html( iroha_identity_t( 'foot_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"ii-foot__legal"} -->
<p class="ii-foot__legal"><?php echo esc_html( iroha_identity_t( 'foot_legal' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
