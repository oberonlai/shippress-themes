<?php
/**
 * Title: Header: split wordmark over a ruled nav row with the enrol tab
 * Slug: shanai-academy/header-main
 * Categories: shanai-academy
 * Inserter: no
 * Viewport Width: 1440
 * Description: Two-row ledger masthead: wordmark split into two cells by a 3px rule, nav row with a solid emerald ENROL tab docked at the far end.
 */
?>
<!-- wp:group {"align":"full","className":"sa-head","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sa-head"><!-- wp:group {"className":"sa-head__brand","layout":{"type":"default"}} -->
<div class="wp-block-group sa-head__brand"><!-- wp:paragraph {"className":"sa-head__l"} -->
<p class="sa-head__l"><a href="/"><?php echo esc_html( shanai_academy_t( 'wm_l' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sa-head__rule","layout":{"type":"default"}} -->
<div class="wp-block-group sa-head__rule"></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sa-head__r"} -->
<p class="sa-head__r"><a href="/"><?php echo esc_html( shanai_academy_t( 'wm_r' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"sa-head__bar","layout":{"type":"default"}} -->
<div class="wp-block-group sa-head__bar"><!-- wp:navigation {"overlayMenu":"mobile","hasIcon":false,"className":"sa-nav","layout":{"type":"flex","orientation":"horizontal"}} /--><!-- wp:paragraph {"className":"sa-tab"} -->
<p class="sa-tab"><a href="/enrol/"><?php echo esc_html( shanai_academy_t( 'tab_enrol' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
