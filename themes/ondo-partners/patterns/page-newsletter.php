<?php
/**
 * Title: Page: newsletter
 * Slug: ondo-partners/page-newsletter
 * Categories: ondo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: The Pathway Note: cover head, the subscribe form, what each letter contains, cadence and privacy.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"on-cover","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-cover"><!-- wp:group {"className":"on-cover__text","layout":{"type":"default"}} -->
<div class="wp-block-group on-cover__text"><!-- wp:paragraph {"className":"on-label"} -->
<p class="on-label"><?php echo esc_html( ondo_partners_t( 'nl_9' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"on-h1 on-h1--inner"} -->
<h1 class="wp-block-heading on-h1 on-h1--inner has-xx-large-font-size"><?php echo esc_html( ondo_partners_t( 'nl_10' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"on-lede"} -->
<p class="on-lede"><?php echo esc_html( ondo_partners_t( 'nl_11' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-cover__field sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group on-cover__field sp-parallax"><!-- wp:html -->
<div class="sp-parallax__layer on-ghost on-ghost--cover" aria-hidden="true"><span class="on-ghost__w on-ghost__w--a">NOTE</span><span class="on-ghost__w on-ghost__w--f">MONTHLY</span></div>
<!-- /wp:html --><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"on-cover__frame"} -->
<figure class="wp-block-image size-large on-cover__frame"><img src="<?php echo ondo_partners_img( 'img-15.webp' ); ?>" alt="<?php echo ondo_partners_a( 'alt_img15' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","anchor":"subscribe","className":"on-sec on-form","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-sec on-form" id="subscribe"><!-- wp:group {"className":"on-in on-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group on-in on-in--760"><!-- wp:heading {"level":2,"className":"on-subscribe__h"} -->
<h2 class="wp-block-heading on-subscribe__h"><?php echo esc_html( ondo_partners_t( 'nl_1' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"on-small"} -->
<p class="on-small"><?php echo esc_html( ondo_partners_t( 'nl_2' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'review@ondo-partners.example',
	'label'   => ondo_partners_t( 'forms_email' ),
	'submit'  => ondo_partners_t( 'forms_subscribe' ),
	'notice'  => ondo_partners_t( 'forms_mail_notice' ),
	'subject' => ondo_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"on-sec on-sec--pale","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-sec on-sec--pale"><!-- wp:group {"className":"on-in on-in--1000","layout":{"type":"default"}} -->
<div class="wp-block-group on-in on-in--1000"><!-- wp:group {"className":"on-cards on-cards--3 sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group on-cards on-cards--3 sp-stagger"><!-- wp:group {"className":"on-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group on-card sp-reveal sp-reveal--up"><!-- wp:group {"className":"on-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group on-card__body"><!-- wp:heading {"level":3,"className":"on-card__t"} -->
<h3 class="wp-block-heading on-card__t"><?php echo esc_html( ondo_partners_t( 'nl_3' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:separator {"className":"on-card__rule is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity on-card__rule is-style-wide"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"on-card__p"} -->
<p class="on-card__p"><?php echo esc_html( ondo_partners_t( 'nl_4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group on-card sp-reveal sp-reveal--up"><!-- wp:group {"className":"on-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group on-card__body"><!-- wp:heading {"level":3,"className":"on-card__t"} -->
<h3 class="wp-block-heading on-card__t"><?php echo esc_html( ondo_partners_t( 'nl_5' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:separator {"className":"on-card__rule is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity on-card__rule is-style-wide"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"on-card__p"} -->
<p class="on-card__p"><?php echo esc_html( ondo_partners_t( 'nl_6' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"on-card sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group on-card sp-reveal sp-reveal--up"><!-- wp:group {"className":"on-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group on-card__body"><!-- wp:heading {"level":3,"className":"on-card__t"} -->
<h3 class="wp-block-heading on-card__t"><?php echo esc_html( ondo_partners_t( 'nl_7' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:separator {"className":"on-card__rule is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity on-card__rule is-style-wide"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"on-card__p"} -->
<p class="on-card__p"><?php echo esc_html( ondo_partners_t( 'nl_8' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"on-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull on-sec"><!-- wp:group {"className":"on-in on-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group on-in on-in--760"><!-- wp:heading {"level":2,"className":"on-ph"} -->
<h2 class="wp-block-heading on-ph"><?php echo esc_html( ondo_partners_t( 'nl_12' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'nl_13' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'nl_14' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"on-ph"} -->
<h2 class="wp-block-heading on-ph"><?php echo esc_html( ondo_partners_t( 'nl_15' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'nl_16' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'nl_17' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"on-ph"} -->
<h2 class="wp-block-heading on-ph"><?php echo esc_html( ondo_partners_t( 'nl_18' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'nl_19' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( ondo_partners_t( 'nl_20' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
