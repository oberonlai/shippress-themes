<?php
/**
 * Title: Roster notes: newsletter band
 * Slug: kumori-layover/roster
 * Categories: kumori-layover
 * Viewport Width: 1440
 * Description: A tint band with the letter copy at the left and the newsletter slot at the right.
 */
?>
<!-- wp:group {"anchor":"roster","tagName":"section","className":"kl-sec kl-sec--tint kl-roster","layout":{"type":"default"}} -->
<section id="roster" class="wp-block-group kl-sec kl-sec--tint kl-roster"><!-- wp:group {"className":"kl-roster__in","layout":{"type":"default"}} -->
<div class="wp-block-group kl-roster__in"><!-- wp:group {"className":"kl-roster__copy","layout":{"type":"default"}} -->
<div class="wp-block-group kl-roster__copy"><!-- wp:heading {"level":2,"className":"kl-h2"} -->
<h2 class="wp-block-heading kl-h2"><?php echo esc_html( kumori_layover_t( 'ros_h' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"kl-body"} -->
<p class="kl-body"><?php echo esc_html( kumori_layover_t( 'ros_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"kumori-layover/newsletter-form"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
