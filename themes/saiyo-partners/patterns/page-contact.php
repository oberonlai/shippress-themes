<?php
/**
 * Title: Page: contact
 * Slug: saiyo-partners/page-contact
 * Categories: saiyo-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact page: call times, brief form with mailto fallback, what to prepare.
 */
?>
<!-- wp:group {"className":"sy-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-phead"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:paragraph {"className":"sy-label"} -->
<p class="sy-label"><?php echo esc_html( saiyo_partners_t( 'c_contact_k' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--page"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--page"><?php echo esc_html( saiyo_partners_t( 'c_contact_t' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( saiyo_partners_t( 'c_contact_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-nbar","layout":{"type":"default"}} -->
<div class="wp-block-group sy-nbar"><!-- wp:paragraph {"className":"sy-chip sy-chip--line"} -->
<p class="sy-chip sy-chip--line"><?php echo esc_html( saiyo_partners_t( 'nx_chip' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-nbar__t"} -->
<p class="sy-nbar__t"><a href="/cases/"><?php echo esc_html( saiyo_partners_t( 'nx_contact' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-bar__go"} -->
<p class="sy-bar__go"><a class="sy-disc" href="/cases/" aria-label="<?php echo saiyo_partners_a( 'nx_go' ); ?>">→</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-split","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-split"><!-- wp:group {"className":"sy-in sy-split__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-split__in"><!-- wp:group {"className":"sy-split__fig sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-split__fig sp-reveal sp-reveal--up"><!-- wp:group {"className":"sy-split__disc","layout":{"type":"default"}} -->
<div class="wp-block-group sy-split__disc"></div>
<!-- /wp:group --><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sy-split__pic"} -->
<figure class="wp-block-image size-full sy-split__pic"><img src="<?php echo saiyo_partners_img( 'studio-space.webp' ); ?>" alt="<?php echo saiyo_partners_a( 'alt_p12' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-split__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sy-split__txt"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_contact_s0_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_contact_s0_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_contact_s0_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-cta","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cta"><!-- wp:group {"className":"sy-in sy-cta__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-cta__in"><!-- wp:paragraph {"className":"sy-cta__t"} -->
<p class="sy-cta__t"><a href="/contact/"><?php echo esc_html( saiyo_partners_t( 'cta_t' ) ); ?><svg class="sy-arrow" viewBox="0 0 28 28" width="28" height="28" aria-hidden="true"><path d="M7 21 21 7M10 7h11v11" fill="none" stroke="currentColor" stroke-width="3"/></svg></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cta__s"} -->
<p class="sy-cta__s"><span><?php echo esc_html( saiyo_partners_t( 'cta_s' ) ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-prose sy-brief-form","anchor":"brief","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-prose sy-brief-form" id="brief"><!-- wp:group {"className":"sy-in sy-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in sy-in--760"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s sy-brief-form__h"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s sy-brief-form__h"><?php echo esc_html( saiyo_partners_t( 'ct_form' ) ); ?></h2>
<!-- /wp:heading --><?php
ob_start(); ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:brief@saiyo-partners.example"><?php echo esc_html( saiyo_partners_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?><!-- wp:paragraph {"className":"sy-prose__p"} -->
<p class="sy-prose__p"><?php echo esc_html( saiyo_partners_t( 'ct_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-csw sy-csw--g","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-csw sy-csw--g"><!-- wp:group {"className":"sy-in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-in"><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_contact_s1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_contact_s1_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_contact_s1_b2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"sy-ul"} -->
<ul class="wp-block-list sy-ul"><!-- wp:list-item -->
<li><?php echo esc_html( saiyo_partners_t( 'ct_prep1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( saiyo_partners_t( 'ct_prep2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( saiyo_partners_t( 'ct_prep3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( saiyo_partners_t( 'ct_prep4' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__in","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__in"><!-- wp:group {"className":"sy-cs__l","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__l"><!-- wp:heading {"level":2,"className":"sy-h2 sy-h2--s"} -->
<h2 class="wp-block-heading sy-h2 sy-h2--s"><?php echo esc_html( saiyo_partners_t( 'c_contact_s2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sy-cs__r sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sy-cs__r sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_contact_s2_b1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sy-cs__b"} -->
<p class="sy-cs__b"><?php echo esc_html( saiyo_partners_t( 'c_contact_s2_b2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
