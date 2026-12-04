<?php
/**
 * Title: Page: Contact
 * Slug: sousa-studio/page-contact
 * Categories: sousa-studio
 * Keywords: page
 * Viewport Width: 1440
 * Inserter: no
 * Description: Inner page, en: Page: Contact
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ss-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-pagehead"><!-- wp:group {"className":"ss-card sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group ss-card sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ss-card__img"} -->
<figure class="wp-block-image size-full ss-card__img"><img src="<?php echo sousa_studio_img( 'p14.webp' ); ?>" alt="<?php echo sousa_studio_a( 'x2a951786' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ss-wrap ss-pagehead__text","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap ss-pagehead__text"><!-- wp:heading {"level":1,"className":"ss-h1page"} -->
<h1 class="wp-block-heading ss-h1page"><?php echo esc_html( sousa_studio_t( 'xbbaff128' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ss-lead"} -->
<p class="ss-lead"><?php echo esc_html( sousa_studio_t( 'x075bea8e' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ss-sec ss-ps ss-ps--night","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-sec ss-ps ss-ps--night"><!-- wp:group {"className":"ss-wrap ss-ps__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap ss-ps__grid"><!-- wp:group {"className":"ss-ps__head","layout":{"type":"default"}} -->
<div class="wp-block-group ss-ps__head"><!-- wp:heading {"level":2,"className":"ss-h2"} -->
<h2 class="wp-block-heading ss-h2"><?php echo esc_html( sousa_studio_t( 'x49acdafc' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ss-ps__body","layout":{"type":"default"}} -->
<div class="wp-block-group ss-ps__body"><!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'x99c36d6a' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'xa821752b' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ss-sec ss-ps ss-ps--pale","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-sec ss-ps ss-ps--pale"><!-- wp:group {"className":"ss-wrap ss-ps__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap ss-ps__grid"><!-- wp:group {"className":"ss-ps__head","layout":{"type":"default"}} -->
<div class="wp-block-group ss-ps__head"><!-- wp:heading {"level":2,"className":"ss-h2"} -->
<h2 class="wp-block-heading ss-h2"><?php echo esc_html( sousa_studio_t( 'x877fa60c' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ss-ps__body","layout":{"type":"default"}} -->
<div class="wp-block-group ss-ps__body"><!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'x32fcdf1e' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'xca8613f1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'xe0bebe3f' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","anchor":"message","className":"ss-sec ss-formsec","layout":{"type":"default"}} -->
<section id="message" class="wp-block-group alignfull ss-sec ss-formsec"><!-- wp:group {"className":"ss-wrap ss-formsec__in","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap ss-formsec__in"><!-- wp:heading {"level":2,"className":"ss-h2"} -->
<h2 class="wp-block-heading ss-h2"><?php echo esc_html( sousa_studio_t( 'xcc5fd9b9' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'xa682ed57' ) ); ?></p>
<!-- /wp:paragraph -->
<?php ob_start(); ?>
<div class="ss-fallback"><a class="wp-element-button ss-pill ss-pill--big ss-pill--night" href="mailto:hello@sousa-studio.example?subject=<?php echo rawurlencode( sousa_studio_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( sousa_studio_t( 'contact_email' ) ); ?></a><p class="ss-fallback__note"><?php echo esc_html( sousa_studio_t( 'forms_contact_note' ) ); ?></p></div>
<?php $fallback = ob_get_clean(); ?>
<?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ss-sec ss-ps ss-ps--night","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-sec ss-ps ss-ps--night"><!-- wp:group {"className":"ss-wrap ss-ps__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap ss-ps__grid"><!-- wp:heading {"level":2,"className":"ss-h2"} -->
<h2 class="wp-block-heading ss-h2"><?php echo esc_html( sousa_studio_t( 'x6a7e7316' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"ss-ps__body","layout":{"type":"default"}} -->
<div class="wp-block-group ss-ps__body"><!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'x7bc65074' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'x7f803b89' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<div class="ss-tblwrap"><table class="ss-tbl ss-tbl--hours"><thead><tr><th scope="col"><?php echo esc_html( sousa_studio_t( 'x4e97aeea' ) ); ?></th><th scope="col"><?php echo esc_html( sousa_studio_t( 'x12443370' ) ); ?></th></tr></thead><tbody><tr><td class="ss-td-0"><span class="ss-cell-label"><?php echo esc_html( sousa_studio_t( 'x4e97aeea' ) ); ?></span><?php echo esc_html( sousa_studio_t( 'x5af21f68' ) ); ?></td><td class="ss-td-1"><span class="ss-cell-label"><?php echo esc_html( sousa_studio_t( 'x12443370' ) ); ?></span><?php echo esc_html( sousa_studio_t( 'xc3ce9880' ) ); ?></td></tr><tr><td class="ss-td-0"><span class="ss-cell-label"><?php echo esc_html( sousa_studio_t( 'x4e97aeea' ) ); ?></span><?php echo esc_html( sousa_studio_t( 'x539156d7' ) ); ?></td><td class="ss-td-1"><span class="ss-cell-label"><?php echo esc_html( sousa_studio_t( 'x12443370' ) ); ?></span><?php echo esc_html( sousa_studio_t( 'xa3f81ea1' ) ); ?></td></tr><tr><td class="ss-td-0"><span class="ss-cell-label"><?php echo esc_html( sousa_studio_t( 'x4e97aeea' ) ); ?></span><?php echo esc_html( sousa_studio_t( 'x092bbaa3' ) ); ?></td><td class="ss-td-1"><span class="ss-cell-label"><?php echo esc_html( sousa_studio_t( 'x12443370' ) ); ?></span><?php echo esc_html( sousa_studio_t( 'x18f62126' ) ); ?></td></tr><tr><td class="ss-td-0"><span class="ss-cell-label"><?php echo esc_html( sousa_studio_t( 'x4e97aeea' ) ); ?></span><?php echo esc_html( sousa_studio_t( 'xaa5ad9f5' ) ); ?></td><td class="ss-td-1"><span class="ss-cell-label"><?php echo esc_html( sousa_studio_t( 'x12443370' ) ); ?></span><?php echo esc_html( sousa_studio_t( 'x03f4a478' ) ); ?></td></tr></tbody></table></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"ss-sec ss-ps ss-ps--pale","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ss-sec ss-ps ss-ps--pale"><!-- wp:group {"className":"ss-wrap ss-ps__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap ss-ps__grid"><!-- wp:group {"className":"ss-ps__head","layout":{"type":"default"}} -->
<div class="wp-block-group ss-ps__head"><!-- wp:heading {"level":2,"className":"ss-h2"} -->
<h2 class="wp-block-heading ss-h2"><?php echo esc_html( sousa_studio_t( 'x53e7b63d' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"ss-ps__body","layout":{"type":"default"}} -->
<div class="wp-block-group ss-ps__body"><!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'x59eb96c6' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( sousa_studio_t( 'x48ecbfe4' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
