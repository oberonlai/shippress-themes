<?php
/**
 * Title: Home: final booking band with waitlist slot
 * Slug: hyoban-partners/front-final
 * Categories: hyoban-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink band with the booking bar docked across its top edge, the repeated call to action and the waitlist email slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"hp-final","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull hp-final"><!-- wp:group {"className":"hp-bar hp-bar--final","layout":{"type":"default"}} -->
<div class="wp-block-group hp-bar hp-bar--final"><!-- wp:paragraph {"className":"hp-bar__label"} -->
<p class="hp-bar__label"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M5 4h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Zm1 5v9h12V9H6Zm2-6h2v3H8V3Zm6 0h2v3h-2V3Z" fill="currentColor"/></svg><span><?php echo esc_html( hyoban_partners_t( 'bar_label' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hp-bar__tabs","layout":{"type":"default"}} -->
<div class="wp-block-group hp-bar__tabs"><!-- wp:paragraph {"className":"hp-tab"} -->
<p class="hp-tab"><a href="#calendar"><span class="hp-tab__d"><?php echo esc_html( hyoban_partners_t( 'bar_d1' ) ); ?></span><span class="hp-tab__s"><?php echo esc_html( hyoban_partners_t( 'bar_s1' ) ); ?></span></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-tab"} -->
<p class="hp-tab"><a href="#calendar"><span class="hp-tab__d"><?php echo esc_html( hyoban_partners_t( 'bar_d2' ) ); ?></span><span class="hp-tab__s"><?php echo esc_html( hyoban_partners_t( 'bar_s2' ) ); ?></span></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-tab"} -->
<p class="hp-tab"><a href="#calendar"><span class="hp-tab__d"><?php echo esc_html( hyoban_partners_t( 'bar_d3' ) ); ?></span><span class="hp-tab__s"><?php echo esc_html( hyoban_partners_t( 'bar_s3' ) ); ?></span></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-tab"} -->
<p class="hp-tab"><a href="#calendar"><span class="hp-tab__d"><?php echo esc_html( hyoban_partners_t( 'bar_d4' ) ); ?></span><span class="hp-tab__s"><?php echo esc_html( hyoban_partners_t( 'bar_s4' ) ); ?></span></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"hp-btn hp-btn--red hp-bar__btn"} -->
<p class="hp-btn hp-btn--red hp-bar__btn"><a href="#calendar"><?php echo esc_html( hyoban_partners_t( 'bar_btn' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-in hp-final__in","layout":{"type":"default"}} -->
<div class="wp-block-group hp-in hp-final__in"><!-- wp:group {"className":"hp-final__photo","layout":{"type":"default"}} -->
<div class="wp-block-group hp-final__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hp-photo hp-photo--43"} -->
<figure class="wp-block-image size-full hp-photo hp-photo--43"><img src="<?php echo hyoban_partners_img( 'team-at-table.webp' ); ?>" alt="<?php echo hyoban_partners_a( 'final_alt' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"hp-final__text","layout":{"type":"default"}} -->
<div class="wp-block-group hp-final__text"><!-- wp:heading {"className":"hp-h2 hp-h2--on-ink"} -->
<h2 class="wp-block-heading hp-h2 hp-h2--on-ink"><?php echo esc_html( hyoban_partners_t( 'final_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hp-final__p"} -->
<p class="hp-final__p"><?php echo esc_html( hyoban_partners_t( 'final_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"hp-btn hp-btn--red"} -->
<p class="hp-btn hp-btn--red"><a href="#calendar"><?php echo esc_html( hyoban_partners_t( 'cta' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hp-wait","layout":{"type":"default"}} -->
<div class="wp-block-group hp-wait"><!-- wp:heading {"level":3,"className":"hp-h3 hp-h3--on-ink"} -->
<h3 class="wp-block-heading hp-h3 hp-h3--on-ink"><?php echo esc_html( hyoban_partners_t( 'wait_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hp-final__p"} -->
<p class="hp-final__p"><?php echo esc_html( hyoban_partners_t( 'wait_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hp-slot hp-slot--dark","layout":{"type":"default"}} -->
<div class="wp-block-group hp-slot hp-slot--dark"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@hyoban-partners.example',
	'label'   => hyoban_partners_t( 'forms_email' ),
	'submit'  => hyoban_partners_t( 'forms_subscribe' ),
	'notice'  => hyoban_partners_t( 'forms_mail_notice' ),
	'subject' => hyoban_partners_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
