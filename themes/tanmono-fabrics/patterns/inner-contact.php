<?php
/**
 * Title: Visit and contact: address, hours and message
 * Slug: tanmono-fabrics/inner-contact
 * Categories: tanmono-fabrics
 * Inserter: no
 * Viewport Width: 1440
 * Description: The Visit page: a photograph window of the shop front, the address, hours, how to get there, both email addresses and the contact form slot.
 */
?>
<!-- wp:group {"className":"tf-win sp-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group tf-win sp-parallax"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo tanmono_fabrics_img( 'p18-shop-front.webp' ); ?>" alt="<?php echo tanmono_fabrics_a( 'alt_p18' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"tf-sec tf-inner","layout":{"type":"default"}} -->
<section class="wp-block-group tf-sec tf-inner"><!-- wp:group {"className":"tf-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-wrap"><!-- wp:heading {"level":1,"className":"tf-h1 tf-h1--inner"} -->
<h1 class="wp-block-heading tf-h1 tf-h1--inner"><?php echo esc_html( tanmono_fabrics_t( 'vi_h' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-lede"} -->
<p class="tf-lede"><?php echo esc_html( tanmono_fabrics_t( 'vi_lede' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"tf-visit","layout":{"type":"default"}} -->
<div class="wp-block-group tf-visit"><!-- wp:group {"className":"tf-visit__dl","layout":{"type":"default"}} -->
<div class="wp-block-group tf-visit__dl"><!-- wp:html -->
<dl class="tf-dl"><div><dt><?php echo esc_html( tanmono_fabrics_t( 'ct_addr_l' ) ); ?></dt><dd><?php echo esc_html( tanmono_fabrics_t( 'ct_addr' ) ); ?></dd></div><div><dt><?php echo esc_html( tanmono_fabrics_t( 'ct_hours_l' ) ); ?></dt><dd><span><b><?php echo esc_html( tanmono_fabrics_t( 'ct_h1' ) ); ?></b> <?php echo esc_html( tanmono_fabrics_t( 'ct_v1' ) ); ?></span><span><b><?php echo esc_html( tanmono_fabrics_t( 'ct_h2' ) ); ?></b> <?php echo esc_html( tanmono_fabrics_t( 'ct_v2' ) ); ?></span><span><b><?php echo esc_html( tanmono_fabrics_t( 'ct_h3' ) ); ?></b> <?php echo esc_html( tanmono_fabrics_t( 'ct_v3' ) ); ?></span><span><b><?php echo esc_html( tanmono_fabrics_t( 'ct_h4' ) ); ?></b> <?php echo esc_html( tanmono_fabrics_t( 'ct_v4' ) ); ?></span></dd></div><div><dt><?php echo esc_html( tanmono_fabrics_t( 'vi_how_l' ) ); ?></dt><dd><?php echo esc_html( tanmono_fabrics_t( 'vi_how' ) ); ?></dd></div><div><dt><?php echo esc_html( tanmono_fabrics_t( 'vi_mail_l' ) ); ?></dt><dd><a href="mailto:hello@tanmono-fabrics.example">hello@tanmono-fabrics.example</a><br/><a href="mailto:swatches@tanmono-fabrics.example">swatches@tanmono-fabrics.example</a></dd></div></dl>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"tf-visit__form","layout":{"type":"default"}} -->
<div class="wp-block-group tf-visit__form"><!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'vi_form_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'vi_form_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"tf-form-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group tf-form-wrap">
<?php
ob_start(); ?>
<!-- wp:buttons {"className":"tf-btn"} -->
<div class="wp-block-buttons tf-btn"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@tanmono-fabrics.example?subject=<?php echo rawurlencode( tanmono_fabrics_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( tanmono_fabrics_t( 'vi_btn' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
