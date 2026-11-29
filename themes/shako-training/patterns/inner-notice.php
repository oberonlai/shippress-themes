<?php
/**
 * Title: Inner: closure notice bar
 * Slug: shako-training/inner-notice
 * Categories: shako-training
 * Keywords: notice, closure, reception
 * Inserter: no
 * Description: Flat straw notice bar for the contact page carrying the reception closure dates.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sh-intake","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sh-intake"><!-- wp:group {"className":"sh-intake__wrap sp-reveal sp-reveal--wipe","layout":{"type":"default"}} -->
<div class="wp-block-group sh-intake__wrap sp-reveal sp-reveal--wipe"><!-- wp:group {"className":"sh-intake__bar","layout":{"type":"default"}} -->
<div class="wp-block-group sh-intake__bar"><!-- wp:paragraph {"className":"sh-intake__label"} -->
<p class="sh-intake__label"><?php echo esc_html( shako_training_t( 'nt_label' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"sh-intake__dates"} -->
<p class="sh-intake__dates"><?php echo esc_html( shako_training_t( 'nt_text' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
