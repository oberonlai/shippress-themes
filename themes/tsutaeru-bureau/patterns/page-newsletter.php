<?php
/**
 * Title: Page: the Brief Letter
 * Slug: tsutaeru-bureau/page-newsletter
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Question head, ink opener, an ink panel with the newsletter slot and three promises, past letters and how a request works.
 */
?>
<!-- wp:group {"className":"tb-head","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-head">
<!-- wp:group {"className":"tb-head__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-head__panel">
<!-- wp:heading {"level":1,"className":"tb-h1 tb-h1--head"} -->
<h1 class="wp-block-heading tb-h1 tb-h1--head"><?php echo esc_html( tsutaeru_bureau_t( 'nl_q1' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'nl_q2' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'nl_q3' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-tagline"} -->
<p class="tb-tagline"><?php echo esc_html( tsutaeru_bureau_t( 'nl_tag' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-head__ph sp-parallax tb-par-8","layout":{"type":"default"}} -->
<div class="wp-block-group tb-head__ph sp-parallax tb-par-8">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tsutaeru_bureau_img( 'h17-letters.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h17' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":2,"className":"tb-opener__t"} -->
<h2 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'nl_title' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'nl_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-panel tb-panel--ink tb-dark tb-nlpanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-panel--ink tb-dark tb-nlpanel">
<!-- wp:group {"className":"tb-nlpanel__l","layout":{"type":"default"}} -->
<div class="wp-block-group tb-nlpanel__l">
<!-- wp:heading {"level":2,"className":"tb-panel__h"} -->
<h2 class="wp-block-heading tb-panel__h"><?php echo esc_html( tsutaeru_bureau_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<ul class="tb-promises"><li><?php echo esc_html( tsutaeru_bureau_t( 'nl_pr1' ) ); ?></li><li><?php echo esc_html( tsutaeru_bureau_t( 'nl_pr2' ) ); ?></li><li><?php echo esc_html( tsutaeru_bureau_t( 'nl_pr3' ) ); ?></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-nlpanel__r","layout":{"type":"default"}} -->
<div class="wp-block-group tb-nlpanel__r">
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => tsutaeru_bureau_t( 'letter_email' ),
	'label'   => tsutaeru_bureau_t( 'forms_email' ),
	'submit'  => tsutaeru_bureau_t( 'forms_subscribe' ),
	'notice'  => tsutaeru_bureau_t( 'forms_mail_notice' ),
	'subject' => tsutaeru_bureau_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-cols","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cols">
<!-- wp:group {"className":"tb-logpanel tb-logpanel--solo tb-logpanel--past","layout":{"type":"default"}} -->
<div class="wp-block-group tb-logpanel tb-logpanel--solo tb-logpanel--past">
<!-- wp:html -->
<div class="tb-logpanel__head"><h2 class="tb-logpanel__h"><?php echo esc_html( tsutaeru_bureau_t( 'nl_past_h' ) ); ?></h2></div><ul class="tb-log__list" tabindex="0" aria-label="<?php echo tsutaeru_bureau_a( 'nl_past_aria' ); ?>"><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pl1_m' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'pl1_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pl2_m' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'pl2_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pl3_m' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'pl3_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pl4_m' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'pl4_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pl5_m' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'pl5_t' ) ); ?></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'pl6_m' ) ); ?></span></div><span class="tb-log__title"><?php echo esc_html( tsutaeru_bureau_t( 'pl6_t' ) ); ?></span></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-panel tb-story","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-story">
<!-- wp:heading {"level":3,"className":"tb-story__h"} -->
<h3 class="wp-block-heading tb-story__h"><?php echo esc_html( tsutaeru_bureau_t( 'nl_req_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'nl_req_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'nl_req_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
