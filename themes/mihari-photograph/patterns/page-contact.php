<?php
/**
 * Title: Page: Contact
 * Slug: mihari-photograph/page-contact
 * Categories: mihari-photograph
 * Inserter: no
 * Viewport Width: 1440
 * Description: Enquiry page: what to send, the studio and hours beside a matted door plate, and the contact form slot with a mailto fallback button.
 */
?>
<?php
ob_start(); ?>
<!-- wp:buttons {"className":"mp-btns"} -->
<div class="wp-block-buttons mp-btns"><!-- wp:button {"className":"mp-btn"} -->
<div class="wp-block-button mp-btn"><a class="wp-block-button__link wp-element-button" href="mailto:studio@mihari-photograph.example?subject=<?php echo rawurlencode( mihari_photograph_t( 'forms_enquiry_subject' ) ); ?>"><?php echo esc_html( mihari_photograph_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
?>
<!-- wp:group {"tagName":"section","className":"mp-sec mp-inner","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull mp-sec mp-inner"><!-- wp:group {"className":"mp-in mp-line mp-line--head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-line mp-line--head"><!-- wp:paragraph {"className":"mp-line__label"} -->
<p class="mp-line__label"><?php echo esc_html( mihari_photograph_t( 'ct_label' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"mp-rule mp-rule--head","layout":{"type":"default"}} -->
<div class="wp-block-group mp-rule mp-rule--head"><!-- wp:paragraph {"className":"mp-rule__sp"} -->
<p class="mp-rule__sp"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-intro","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-intro"><!-- wp:paragraph {"className":"mp-lead"} -->
<p class="mp-lead"><?php echo esc_html( mihari_photograph_t( 'contact_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-in mp-split mp-split--contact","layout":{"type":"default"}} -->
<div class="wp-block-group mp-in mp-split mp-split--contact"><!-- wp:group {"className":"mp-split__fig","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__fig"><!-- wp:group {"className":"mp-fig mp-fig--tall","layout":{"type":"default"}} -->
<div class="wp-block-group mp-fig mp-fig--tall"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"mp-fig__img"} -->
<figure class="wp-block-image size-full mp-fig__img"><img src="<?php echo mihari_photograph_img( 'contact-door.webp' ); ?>" alt="<?php echo mihari_photograph_a( 'alt_p16' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"mp-capline"} -->
<p class="mp-capline"><?php echo esc_html( mihari_photograph_t( 'ct_cap' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"mp-split__body","layout":{"type":"default"}} -->
<div class="wp-block-group mp-split__body"><!-- wp:heading {"level":2,"className":"mp-h3 mp-h3--sec"} -->
<h2 class="wp-block-heading mp-h3 mp-h3--sec"><?php echo esc_html( mihari_photograph_t( 'contact_s1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'contact_s1_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mp-h3 mp-h3--sec"} -->
<h2 class="wp-block-heading mp-h3 mp-h3--sec"><?php echo esc_html( mihari_photograph_t( 'contact_s2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'contact_s2_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mp-h3 mp-h3--sec"} -->
<h2 class="wp-block-heading mp-h3 mp-h3--sec"><?php echo esc_html( mihari_photograph_t( 'contact_s3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"mp-prose"} -->
<p class="mp-prose"><?php echo esc_html( mihari_photograph_t( 'contact_s3_b' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"mp-h3 mp-h3--sec"} -->
<h2 class="wp-block-heading mp-h3 mp-h3--sec"><?php echo esc_html( mihari_photograph_t( 'ct_form_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:group {"className":"mp-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group mp-formbox"><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
