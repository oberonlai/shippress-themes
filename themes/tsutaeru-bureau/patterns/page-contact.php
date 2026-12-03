<?php
/**
 * Title: Page: send a brief
 * Slug: tsutaeru-bureau/page-contact
 * Categories: tsutaeru-bureau
 * Keywords: landing, brief
 * Viewport Width: 1440
 * Description: Question head, ink opener, the contact form slot (plugin form or mailto button) beside a what-happens-next panel with address and hours.
 */
?>
<!-- wp:group {"className":"tb-head","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-head">
<!-- wp:group {"className":"tb-head__panel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-head__panel">
<!-- wp:heading {"level":1,"className":"tb-h1 tb-h1--head"} -->
<h1 class="wp-block-heading tb-h1 tb-h1--head"><?php echo esc_html( tsutaeru_bureau_t( 'ct_q1' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'ct_q2' ) ); ?><br><?php echo esc_html( tsutaeru_bureau_t( 'ct_q3' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-tagline"} -->
<p class="tb-tagline"><?php echo esc_html( tsutaeru_bureau_t( 'ct_tag' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-head__ph sp-parallax tb-par-10","layout":{"type":"default"}} -->
<div class="wp-block-group tb-head__ph sp-parallax tb-par-10">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tsutaeru_bureau_img( 'h16-briefpack.webp' ); ?>" alt="<?php echo tsutaeru_bureau_a( 'alt_h16' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-opener","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull tb-opener">
<!-- wp:heading {"level":2,"className":"tb-opener__t"} -->
<h2 class="wp-block-heading tb-opener__t"><?php echo esc_html( tsutaeru_bureau_t( 'ct_title' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:separator {"className":"tb-opener__rule"} -->
<hr class="wp-block-separator has-alpha-channel-opacity tb-opener__rule"/>
<!-- /wp:separator --><!-- wp:paragraph {"className":"tb-opener__sub"} -->
<p class="tb-opener__sub"><?php echo esc_html( tsutaeru_bureau_t( 'ct_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-in tb-pagepanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-in tb-pagepanel">
<!-- wp:group {"className":"tb-cols","layout":{"type":"default"}} -->
<div class="wp-block-group tb-cols">
<!-- wp:group {"className":"tb-panel tb-formpanel","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-formpanel">
<!-- wp:heading {"level":2,"className":"tb-panel__h"} -->
<h2 class="wp-block-heading tb-panel__h"><?php echo esc_html( tsutaeru_bureau_t( 'ct_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'ct_p_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p"} -->
<p class="tb-panel__p"><?php echo esc_html( tsutaeru_bureau_t( 'ct_p_2' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"tb-btns"} -->
<div class="wp-block-buttons tb-btns"><!-- wp:button {"className":"tb-btn tb-btn--red tb-btn--lg"} -->
<div class="wp-block-button tb-btn tb-btn--red tb-btn--lg"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( tsutaeru_bureau_t( 'email' ) ); ?>?subject=<?php echo rawurlencode( tsutaeru_bureau_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( tsutaeru_bureau_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"tb-panel__note"} -->
<p class="tb-panel__note"><?php echo esc_html( tsutaeru_bureau_t( 'forms_contact_note' ) ); ?></p>
<!-- /wp:paragraph --><?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-side","layout":{"type":"default"}} -->
<div class="wp-block-group tb-side">
<!-- wp:group {"className":"tb-logpanel tb-logpanel--solo tb-logpanel--next","layout":{"type":"default"}} -->
<div class="wp-block-group tb-logpanel tb-logpanel--solo tb-logpanel--next">
<!-- wp:html -->
<div class="tb-logpanel__head"><h2 class="tb-logpanel__h"><?php echo esc_html( tsutaeru_bureau_t( 'ct_next_h' ) ); ?></h2></div><ul class="tb-log__list" tabindex="0" aria-label="<?php echo tsutaeru_bureau_a( 'ct_aria' ); ?>"><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?>0</span></div><span class="tb-log__title"><strong><?php echo esc_html( tsutaeru_bureau_t( 'tl_d0' ) ); ?></strong> <span class="tb-log__who"><?php echo esc_html( tsutaeru_bureau_t( 'tl_who' ) ); ?> <?php echo esc_html( tsutaeru_bureau_t( 'tl_who0' ) ); ?></span></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?>14</span></div><span class="tb-log__title"><strong><?php echo esc_html( tsutaeru_bureau_t( 'tl_d14' ) ); ?></strong> <span class="tb-log__who"><?php echo esc_html( tsutaeru_bureau_t( 'tl_who' ) ); ?> <?php echo esc_html( tsutaeru_bureau_t( 'tl_who14' ) ); ?></span></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?>30</span></div><span class="tb-log__title"><strong><?php echo esc_html( tsutaeru_bureau_t( 'tl_d30' ) ); ?></strong> <span class="tb-log__who"><?php echo esc_html( tsutaeru_bureau_t( 'tl_who' ) ); ?> <?php echo esc_html( tsutaeru_bureau_t( 'tl_who30' ) ); ?></span></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?>60</span></div><span class="tb-log__title"><strong><?php echo esc_html( tsutaeru_bureau_t( 'tl_d60' ) ); ?></strong> <span class="tb-log__who"><?php echo esc_html( tsutaeru_bureau_t( 'tl_who' ) ); ?> <?php echo esc_html( tsutaeru_bureau_t( 'tl_who60' ) ); ?></span></span></li><li class="tb-log__row"><div class="tb-log__meta"><span class="tb-chipbox"><?php echo esc_html( tsutaeru_bureau_t( 'tl_day' ) ); ?>90</span></div><span class="tb-log__title"><strong><?php echo esc_html( tsutaeru_bureau_t( 'tl_d90' ) ); ?></strong> <span class="tb-log__who"><?php echo esc_html( tsutaeru_bureau_t( 'tl_who' ) ); ?> <?php echo esc_html( tsutaeru_bureau_t( 'tl_who90' ) ); ?></span></span></li></ul>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"tb-panel tb-visit","layout":{"type":"default"}} -->
<div class="wp-block-group tb-panel tb-visit">
<!-- wp:heading {"level":2,"className":"tb-panel__h"} -->
<h2 class="wp-block-heading tb-panel__h"><?php echo esc_html( tsutaeru_bureau_t( 'ct_visit_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"tb-panel__p tb-panel__p--s"} -->
<p class="tb-panel__p tb-panel__p--s"><?php echo esc_html( tsutaeru_bureau_t( 'ct_hours' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"tb-panel__p tb-panel__p--s"} -->
<p class="tb-panel__p tb-panel__p--s"><?php echo esc_html( tsutaeru_bureau_t( 'ct_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
