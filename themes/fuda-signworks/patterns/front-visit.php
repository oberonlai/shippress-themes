<?php
/**
 * Title: Home: what a visit includes, a hairline checklist
 * Slug: fuda-signworks/front-visit
 * Categories: fuda-signworks
 * Keywords: signage, checklist, visit
 * Viewport Width: 1440
 * Description: A two-column hairline checklist of eight items, each with a pen tick, and a right-aligned visit fee line.
 */
?>
<!-- wp:group {"className":"fs-sec fs-visit","tagName":"section","align":"full","anchor":"visit","layout":{"type":"default"}} -->
<section id="visit" class="wp-block-group alignfull fs-sec fs-visit"><!-- wp:group {"className":"fs-in","layout":{"type":"default"}} -->
<div class="wp-block-group fs-in"><!-- wp:group {"className":"fs-word sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-word sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"fs-h2"} -->
<h2 class="wp-block-heading fs-h2"><?php echo esc_html( fuda_signworks_t( 'visit_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<?php echo fuda_signworks_icon( 'swoosh' ); ?>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"fs-check sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group fs-check sp-reveal sp-reveal--up"><!-- wp:list {"className":"fs-check__list"} -->
<ul class="wp-block-list fs-check__list"><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit1' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit2' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit3' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit4' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit5' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit6' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit7' ) ); ?></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><?php echo esc_html( fuda_signworks_t( 'visit8' ) ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"fs-fee"} -->
<p class="fs-fee"><strong><?php echo esc_html( fuda_signworks_t( 'visit_fee_k' ) ); ?></strong> · <?php echo esc_html( fuda_signworks_t( 'visit_fee' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
