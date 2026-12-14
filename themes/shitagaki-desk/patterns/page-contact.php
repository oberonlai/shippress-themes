<?php
/**
 * Title: Page: contact
 * Slug: shitagaki-desk/page-contact
 * Categories: shitagaki-desk
 * Inserter: no
 * Viewport Width: 1440
 * Description: Address, hours, what to attach, a staircase photo, and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-pagehead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-pagehead"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:html -->
<h1 class="sd-name sd-name--inner"><span class="sd-name__l1"><?php echo esc_html( shitagaki_desk_t( 'ct_n1' ) ); ?></span><span class="sd-name__l2"><?php echo esc_html( shitagaki_desk_t( 'ct_n2' ) ); ?></span></h1>
<!-- /wp:html --><!-- wp:paragraph {"className":"sd-lead sd-lead--page"} -->
<p class="sd-lead sd-lead--page"><?php echo esc_html( shitagaki_desk_t( 'ct_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"tagName":"section","align":"full","className":"sd-sec sd-about","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sd-sec sd-about"><!-- wp:group {"className":"sd-in","layout":{"type":"default"}} -->
<div class="wp-block-group sd-in"><!-- wp:group {"className":"sd-open sd-open--off","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open sd-open--off"><!-- wp:group {"className":"sd-open__l","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__l"><!-- wp:paragraph {"className":"sd-label"} -->
<p class="sd-label"><?php echo esc_html( shitagaki_desk_t( 'lab_ct' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"sd-vt"} -->
<h2 class="wp-block-heading sd-vt"><?php echo esc_html( shitagaki_desk_t( 'ct_ttl' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-open__r","layout":{"type":"default"}} -->
<div class="wp-block-group sd-open__r"><!-- wp:group {"className":"sd-letter","layout":{"type":"default"}} -->
<div class="wp-block-group sd-letter"><!-- wp:group {"className":"sd-letter__txt","layout":{"type":"default"}} -->
<div class="wp-block-group sd-letter__txt"><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'ct_s1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'ct_s1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:list {"className":"sd-fit__l"} -->
<ul class="wp-block-list sd-fit__l"><!-- wp:list-item -->
<li><?php echo esc_html( shitagaki_desk_t( 'ct_a1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( shitagaki_desk_t( 'ct_a2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( shitagaki_desk_t( 'ct_a3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( shitagaki_desk_t( 'ct_a4' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'ct_s2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'ct_s2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'ct_s3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sd-body"} -->
<p class="sd-body"><?php echo esc_html( shitagaki_desk_t( 'ct_s3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<figure class="sd-portrait"><img src="<?php echo shitagaki_desk_img( 'contact-stair.webp' ); ?>" alt="<?php echo shitagaki_desk_a( 'alt_contact-stair' ); ?>" width="800" height="1000" loading="lazy"/></figure>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"sd-formcard","layout":{"type":"default"}} -->
<div class="wp-block-group sd-formcard"><!-- wp:heading {"level":3,"className":"sd-h3"} -->
<h3 class="wp-block-heading sd-h3"><?php echo esc_html( shitagaki_desk_t( 'ct_card' ) ); ?></h3>
<!-- /wp:heading --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"sd-btns"} -->
<div class="wp-block-buttons sd-btns"><!-- wp:button {"className":"sd-pill"} -->
<div class="wp-block-button sd-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@shitagaki-desk.example?subject=<?php echo rawurlencode( shitagaki_desk_t( 'contact_subject' ) ); ?>"><?php echo esc_html( shitagaki_desk_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
