<?php
/**
 * Title: Page: Apply for Cohort 9
 * Slug: seiyaku-academy/page-contact
 * Categories: seiyaku-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Applications close Friday 22 January 2027.
 */
?>
<!-- wp:group {"className":"sy-sec sy-sec--white sy-pagehead","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white sy-pagehead"><!-- wp:group {"className":"sy-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap"><!-- wp:group {"className":"sy-panel","layout":{"type":"default"}} -->
<div class="wp-block-group sy-panel"><!-- wp:paragraph {"className":"sy-chip sy-chip--light"} -->
<p class="sy-chip sy-chip--light"><?php echo esc_html( seiyaku_academy_t( 'kbbaff128' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"sy-h1 sy-h1--inner"} -->
<h1 class="wp-block-heading sy-h1 sy-h1--inner"><?php echo esc_html( seiyaku_academy_t( 'k97e53902' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sy-lead"} -->
<p class="sy-lead"><?php echo esc_html( seiyaku_academy_t( 'k72255dc1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"sy-sec sy-sec--white","align":"full","tagName":"section","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sy-sec sy-sec--white"><!-- wp:group {"className":"sy-wrap sy-prose","layout":{"type":"default"}} -->
<div class="wp-block-group sy-wrap sy-prose"><!-- wp:paragraph {"className":"sy-body"} -->
<p class="sy-body"><?php echo esc_html( seiyaku_academy_t( 'k59042562' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sy-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group sy-formwrap"><?php
ob_start(); ?>
<!-- wp:buttons {"className":"sy-btns"} -->
<div class="wp-block-buttons sy-btns"><!-- wp:button {"className":"sy-cta sy-cta--dark"} -->
<div class="wp-block-button sy-cta sy-cta--dark"><a class="wp-block-button__link wp-element-button" href="mailto:enrol@seiyaku-academy.example"><?php echo esc_html( seiyaku_academy_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
