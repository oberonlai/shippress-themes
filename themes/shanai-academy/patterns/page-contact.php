<?php
/**
 * Title: Page: contact
 * Slug: shanai-academy/page-contact
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ruled split head, room and hours, and the contact form slot with a mailto fallback.
 */
?>
<!-- wp:group {"className":"sa-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-phead"><!-- wp:group {"className":"sa-phead__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sa-phead__grid"><!-- wp:heading {"level":1,"className":"sa-phead__h"} -->
<h1 class="wp-block-heading sa-phead__h"><span class="sa-phead__l"><?php echo esc_html( shanai_academy_t( 'ph_ask_l' ) ); ?></span><span class="sa-phead__rule"></span><span class="sa-phead__r"><?php echo esc_html( shanai_academy_t( 'ph_ask_r' ) ); ?></span></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-in sa-phead__lead","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-phead__lead"><!-- wp:paragraph {"className":"sa-lead sa-lead--dark"} -->
<p class="sa-lead sa-lead--dark"><?php echo esc_html( shanai_academy_t( 'ask_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"sa-sec sa-contact","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sa-sec sa-contact"><!-- wp:group {"className":"sa-in sa-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group sa-in sa-in--760"><!-- wp:heading {"level":3,"className":"sa-h4"} -->
<h3 class="wp-block-heading sa-h4"><?php echo esc_html( shanai_academy_t( 'ask_h_room' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'ask_p_room' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"className":"sa-h4"} -->
<h3 class="wp-block-heading sa-h4"><?php echo esc_html( shanai_academy_t( 'ask_h_write' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php echo esc_html( shanai_academy_t( 'ask_p_write' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-contact__form","layout":{"type":"default"}} -->
<div class="wp-block-group sa-contact__form"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"sa-btns"} -->
<div class="wp-block-buttons sa-btns"><!-- wp:button {"className":"sa-pill"} -->
<div class="wp-block-button sa-pill"><a class="wp-block-button__link wp-element-button" href="mailto:hello@shanai-academy.example"><?php echo esc_html( shanai_academy_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
