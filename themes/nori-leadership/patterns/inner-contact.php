<?php
/**
 * Title: Inner: contact
 * Slug: nori-leadership/inner-contact
 * Categories: nori-leadership
 * Keywords: coaching, leadership, manager
 * Viewport Width: 1440
 * Description: Contact: studio, hours and video on the left; contact form slot with mailto fallback on the right
 */
?>
<!-- wp:group {"align":"full","className":"nl-pagehead","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull nl-pagehead"><!-- wp:group {"className":"nl-wrap nl-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap nl-pagehead__in"><!-- wp:group {"className":"nl-chips nl-chips--on-ink","layout":{"type":"default"}} -->
<div class="wp-block-group nl-chips nl-chips--on-ink"><!-- wp:paragraph {"className":"nl-chip nl-chip--pale"} -->
<p class="nl-chip nl-chip--pale"><?php echo esc_html( nori_leadership_t( 'ct_c1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-chip nl-chip--ink"} -->
<p class="nl-chip nl-chip--ink"><?php echo esc_html( nori_leadership_t( 'ct_c2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1,"className":"nl-h1"} -->
<h1 class="wp-block-heading nl-h1"><?php echo esc_html( nori_leadership_t( 'ct_h1a' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nl-pagehead__lead"} -->
<p class="nl-pagehead__lead"><?php echo esc_html( nori_leadership_t( 'contact_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:html -->
<svg class="nori-seam nori-seam--down" viewBox="0 0 1000 75" preserveAspectRatio="none" aria-hidden="true" focusable="false"><polygon points="0,0 0,75 100,75"/><polygon points="100,0 100,75 200,75"/><polygon points="200,0 200,75 300,75"/><polygon points="300,0 300,75 400,75"/><polygon points="400,0 400,75 500,75"/><polygon points="500,0 500,75 600,75"/><polygon points="600,0 600,75 700,75"/><polygon points="700,0 700,75 800,75"/><polygon points="800,0 800,75 900,75"/><polygon points="900,0 900,75 1000,75"/></svg>
<!-- /wp:html -->

<!-- wp:group {"tagName":"section","align":"full","className":"nl-sec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nl-sec"><!-- wp:group {"className":"nl-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group nl-wrap"><!-- wp:group {"className":"nl-duo nl-duo--even","layout":{"type":"default"}} -->
<div class="wp-block-group nl-duo nl-duo--even"><!-- wp:group {"className":"nl-duo__t","layout":{"type":"default"}} -->
<div class="wp-block-group nl-duo__t"><!-- wp:heading {"level":2,"className":"nl-h2 sp-reveal sp-reveal--up nl-rise nl-h2--solo"} -->
<h2 class="wp-block-heading nl-h2 sp-reveal sp-reveal--up nl-rise nl-h2--solo"><?php echo esc_html( nori_leadership_t( 'contact_s1_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nl-body"} -->
<p class="nl-body"><?php echo esc_html( nori_leadership_t( 'contact_s1_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-body"} -->
<p class="nl-body"><?php echo esc_html( nori_leadership_t( 'contact_s1_b2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"nl-photo nl-photo--small"} -->
<figure class="wp-block-image size-full nl-photo nl-photo--small"><img src="<?php echo nori_leadership_img( 'img-16.webp' ); ?>" alt="<?php echo nori_leadership_a( 'alt_img16' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"nl-duo__t","layout":{"type":"default"}} -->
<div class="wp-block-group nl-duo__t"><!-- wp:heading {"level":2,"className":"nl-h2 sp-reveal sp-reveal--up nl-rise nl-h2--solo"} -->
<h2 class="wp-block-heading nl-h2 sp-reveal sp-reveal--up nl-rise nl-h2--solo"><?php echo esc_html( nori_leadership_t( 'contact_s2_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"nl-body"} -->
<p class="nl-body"><?php echo esc_html( nori_leadership_t( 'contact_s2_b1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"nl-body"} -->
<p class="nl-body"><?php echo esc_html( nori_leadership_t( 'contact_s2_b2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"nl-formbox","layout":{"type":"default"}} -->
<div class="wp-block-group nl-formbox"><?php
ob_start(); ?>
<div class="wp-block-buttons nl-btns"><div class="wp-block-button nl-btn nl-btn--arrow"><a class="wp-block-button__link wp-element-button" href="mailto:hello@nori-leadership.example?subject=<?php echo rawurlencode( nori_leadership_t( 'contact_mail_subject' ) ); ?>"><?php echo esc_html( nori_leadership_t( 'contact_mail_label' ) ); ?></a></div></div>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
