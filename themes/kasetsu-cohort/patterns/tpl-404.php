<?php
/**
 * Title: Template: page not found
 * Slug: kasetsu-cohort/tpl-404
 * Categories: kasetsu-cohort
 * Inserter: no
 * Viewport Width: 1440
 * Description: Chip, short headline and a way back.
 */
?>
<!-- wp:group {"className":"kc-sec kc-nf","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-nf"><!-- wp:group {"className":"kc-in kc-in--760","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-in--760"><!-- wp:paragraph {"className":"kc-chip"} -->
<p class="kc-chip"><?php echo esc_html( kasetsu_cohort_t( 'nf_chip' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display-l","className":"kc-h1d"} -->
<h1 class="wp-block-heading kc-h1d has-display-l-font-size"><?php echo esc_html( kasetsu_cohort_t( 'nf_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kc-sub"} -->
<p class="kc-sub"><?php echo esc_html( kasetsu_cohort_t( 'nf_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kc-more"} -->
<p class="kc-more"><a href="/"><?php echo esc_html( kasetsu_cohort_t( 'nf_link' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
