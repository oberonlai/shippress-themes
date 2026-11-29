<?php
/**
 * Title: The Cloth Letter: newsletter band
 * Slug: tanmono-fabrics/front-letter
 * Categories: tanmono-fabrics
 * Viewport Width: 1440
 * Description: A rose-tint band with a centred heading, one sentence and the newsletter slot.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"letter","className":"tf-sec tf-sec--letter","layout":{"type":"default"}} -->
<section id="letter" class="wp-block-group tf-sec tf-sec--letter"><!-- wp:group {"className":"tf-letter","layout":{"type":"default"}} -->
<div class="wp-block-group tf-letter"><!-- wp:heading {"level":2,"className":"tf-h2"} -->
<h2 class="wp-block-heading tf-h2"><?php echo esc_html( tanmono_fabrics_t( 'nl_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"tf-body"} -->
<p class="tf-body"><?php echo esc_html( tanmono_fabrics_t( 'nl_p' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"tanmono-fabrics/newsletter-form"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
