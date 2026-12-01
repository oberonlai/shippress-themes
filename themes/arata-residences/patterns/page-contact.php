<?php
/**
 * Title: Page: Contact
 * Slug: arata-residences/page-contact
 * Categories: arata-residences
 * Keywords: hotel, crew, page-contact
 * Viewport Width: 1440
 * Inserter: no
 * Description: Contact: page head, address and desk hours beside a photograph, then a contact form slot with a mailto fallback.
 */
?>
<?php
ob_start(); ?>
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"ar-btn ar-btn--amber"} -->
<div class="wp-block-button ar-btn ar-btn--amber"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( arata_residences_t( 'f_email' ) ); ?>?subject=<?php echo rawurlencode( arata_residences_t( 'pg_contact_subject' ) ); ?>"><?php echo esc_html( arata_residences_t( 'pg_contact_mail' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
?>
<!-- wp:group {"className":"ar-pagehead ar-pagehead--plain","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-pagehead ar-pagehead--plain"><!-- wp:group {"className":"ar-in ar-pagehead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-pagehead__in"><!-- wp:heading {"level":1,"className":"ar-h1 ar-h1--page"} -->
<h1 class="wp-block-heading ar-h1 ar-h1--page"><?php echo esc_html( arata_residences_t( 'ci_contact_title' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-pagehead__lede"} -->
<p class="ar-pagehead__lede"><?php echo esc_html( arata_residences_t( 'ci_contact_intro' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--white","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--white"><!-- wp:group {"className":"ar-wide ar-split","layout":{"type":"default"}} -->
<div class="wp-block-group ar-wide ar-split"><!-- wp:group {"className":"ar-split__media","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__media"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ar-photo ar-photo--32"} -->
<figure class="wp-block-image size-full ar-photo ar-photo--32"><img src="<?php echo arata_residences_img( 'img-09-desk.webp' ); ?>" alt="<?php echo arata_residences_a( 'alt_img09' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --><!-- wp:group {"className":"ar-split__text","layout":{"type":"default"}} -->
<div class="wp-block-group ar-split__text"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_contact_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"ar-h3"} -->
<h3 class="wp-block-heading ar-h3"><?php echo esc_html( arata_residences_t( 'contact_hours_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l4' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( arata_residences_t( 'pg_contact_l5' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"ar-block ar-block--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ar-block ar-block--pale"><!-- wp:group {"className":"ar-in ar-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group ar-in ar-formwrap"><!-- wp:heading {"level":2,"className":"ar-h2"} -->
<h2 class="wp-block-heading ar-h2"><?php echo esc_html( arata_residences_t( 'ci_contact_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_contact_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"ar-prose"} -->
<p class="ar-prose"><?php echo esc_html( arata_residences_t( 'ci_contact_s2_p2' ) ); ?></p>
<!-- /wp:paragraph --><?php echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) ); ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
