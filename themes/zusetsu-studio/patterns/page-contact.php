<?php
/**
 * Title: Page: contact
 * Slug: zusetsu-studio/page-contact
 * Categories: zusetsu-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Address, hours, what to put in a brief and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"zs-sec zs-sec--pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec zs-sec--pagehead"><!-- wp:group {"className":"zs-in","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in"><!-- wp:paragraph {"className":"zs-label"} -->
<p class="zs-label"><?php echo esc_html( zusetsu_studio_t( 'ct_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"zs-h1 zs-h1--inner"} -->
<h1 class="wp-block-heading zs-h1 zs-h1--inner has-xx-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'ct_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-sub","fontSize":"lead"} -->
<p class="zs-sub has-lead-font-size"><?php echo esc_html( zusetsu_studio_t( 'ct_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"zs-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull zs-sec"><!-- wp:group {"className":"zs-in zs-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group zs-in zs-in--760"><!-- wp:heading {"level":2,"fontSize":"x-large","className":"zs-h2 zs-h2--md"} -->
<h2 class="wp-block-heading zs-h2 zs-h2--md has-x-large-font-size"><?php echo esc_html( zusetsu_studio_t( 'ct_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"zs-body zs-body--lg"} -->
<p class="zs-body zs-body--lg"><?php echo esc_html( zusetsu_studio_t( 'ct_p1' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"zs-btns"} -->
<div class="wp-block-buttons zs-btns"><!-- wp:button {"className":"zs-btn zs-btn--cobalt zs-btn--arrow"} -->
<div class="wp-block-button zs-btn zs-btn--cobalt zs-btn--arrow"><a class="wp-block-button__link wp-element-button" href="mailto:studio@zusetsu.example?subject=<?php echo rawurlencode( zusetsu_studio_t( 'ct_subject' ) ); ?>"><?php echo esc_html( zusetsu_studio_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?><!-- wp:paragraph {"className":"zs-body"} -->
<p class="zs-body"><?php echo esc_html( zusetsu_studio_t( 'ct_addr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
