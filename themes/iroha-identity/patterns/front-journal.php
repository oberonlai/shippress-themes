<?php
/**
 * Title: Front: journal rows and newsletter
 * Slug: iroha-identity/front-journal
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Home journal rows with category dots and the Margin Notes newsletter box
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-sec ii-journal","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-sec ii-journal"><!-- wp:group {"className":"ii-wrap ii-split","layout":{"type":"default"}} -->
<div class="wp-block-group ii-wrap ii-split"><!-- wp:group {"className":"ii-journal__list","layout":{"type":"default"}} -->
<div class="wp-block-group ii-journal__list"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'jr_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-journal__intro"} -->
<p class="ii-journal__intro"><?php echo esc_html( iroha_identity_t( 'jr_intro' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":11,"query":{"perPage":2,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"ii-jlist"} -->
<div class="wp-block-query ii-jlist"><!-- wp:post-template -->
<!-- wp:group {"className":"ii-jrow","layout":{"type":"default"}} -->
<div class="wp-block-group ii-jrow"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"ii-jrow__img"} /-->

<!-- wp:group {"className":"ii-jrow__text","layout":{"type":"default"}} -->
<div class="wp-block-group ii-jrow__text"><!-- wp:group {"className":"ii-jrow__meta","layout":{"type":"default"}} -->
<div class="wp-block-group ii-jrow__meta"><!-- wp:post-terms {"term":"category","className":"ii-jrow__cat"} /-->

<!-- wp:post-date {"className":"ii-jrow__date"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"className":"ii-jrow__title"} /-->

<!-- wp:post-excerpt {"excerptLength":30,"className":"ii-jrow__excerpt"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"ii-letter","layout":{"type":"default"}} -->
<div class="wp-block-group ii-letter"><!-- wp:paragraph {"className":"ii-eyebrow"} -->
<p class="ii-eyebrow"><?php echo esc_html( iroha_identity_t( 'letter_eyebrow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"ii-letter__h"} -->
<h3 class="wp-block-heading ii-letter__h"><?php echo esc_html( iroha_identity_t( 'letter_h' ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( iroha_identity_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph -->

<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'hello@iroha-identity.example', 'label' => iroha_identity_t( 'forms_email' ), 'submit' => iroha_identity_t( 'forms_subscribe' ), 'notice' => iroha_identity_t( 'forms_mail_notice' ), 'subject' => iroha_identity_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
