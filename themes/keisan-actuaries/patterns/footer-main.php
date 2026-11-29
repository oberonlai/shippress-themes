<?php
/**
 * Title: Footer
 * Slug: keisan-actuaries/footer-main
 * Categories: keisan-actuaries
 * Keywords: actuarial, consultancy, footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Dark ink footer with the address and hours, two link columns, the quarterly notes subscribe slot and a copyright line.
 */
?>
<!-- wp:group {"align":"full","className":"kz-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kz-footer"><!-- wp:group {"className":"kz-fcols","layout":{"type":"default"}} -->
<div class="wp-block-group kz-fcols"><!-- wp:group {"className":"kz-fcol kz-fcol--brand","layout":{"type":"default"}} -->
<div class="wp-block-group kz-fcol kz-fcol--brand"><!-- wp:paragraph {"className":"kz-fbrand"} -->
<p class="kz-fbrand"><?php echo esc_html( keisan_actuaries_t( 'wm_name' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-fsmall"} -->
<p class="kz-fsmall"><?php echo esc_html( keisan_actuaries_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-fsmall"} -->
<p class="kz-fsmall"><?php echo esc_html( keisan_actuaries_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-fsmall"} -->
<p class="kz-fsmall"><a href="mailto:hello@keisan-actuaries.example"><?php echo esc_html( keisan_actuaries_t( 'f_email' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group kz-fcol"><!-- wp:paragraph {"className":"kz-fhead"} -->
<p class="kz-fhead"><?php echo esc_html( keisan_actuaries_t( 'f_h1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-flink"} -->
<p class="kz-flink"><a href="<?php echo keisan_actuaries_url( '/about/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'f_about' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-flink"} -->
<p class="kz-flink"><a href="<?php echo keisan_actuaries_url( '/engagements/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'f_engagements' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-flink"} -->
<p class="kz-flink"><a href="<?php echo keisan_actuaries_url( '/fees/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'f_fees' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-flink"} -->
<p class="kz-flink"><a href="<?php echo keisan_actuaries_url( '/news/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'f_notes' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group kz-fcol"><!-- wp:paragraph {"className":"kz-fhead"} -->
<p class="kz-fhead"><?php echo esc_html( keisan_actuaries_t( 'f_h2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-flink"} -->
<p class="kz-flink"><a href="<?php echo keisan_actuaries_url( '/request-a-brief/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'f_request' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-flink"} -->
<p class="kz-flink"><a href="<?php echo keisan_actuaries_url( '/privacy/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'f_privacy' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"kz-flink"} -->
<p class="kz-flink"><a href="<?php echo keisan_actuaries_url( '/terms/' ); ?>"><?php echo esc_html( keisan_actuaries_t( 'f_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-fcol kz-fcol--nl","layout":{"type":"default"}} -->
<div class="wp-block-group kz-fcol kz-fcol--nl"><!-- wp:paragraph {"className":"kz-fhead"} -->
<p class="kz-fhead"><?php echo esc_html( keisan_actuaries_t( 'f_nl_h' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"kz-fnl","layout":{"type":"default"}} -->
<div class="wp-block-group kz-fnl"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@keisan-actuaries.example',
	'label'   => keisan_actuaries_t( 'forms_email' ),
	'submit'  => keisan_actuaries_t( 'forms_subscribe' ),
	'notice'  => keisan_actuaries_t( 'forms_mail_notice' ),
	'subject' => keisan_actuaries_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"kz-fbottom","layout":{"type":"default"}} -->
<div class="wp-block-group kz-fbottom"><!-- wp:paragraph {"className":"kz-fsmall"} -->
<p class="kz-fsmall"><?php echo esc_html( keisan_actuaries_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
