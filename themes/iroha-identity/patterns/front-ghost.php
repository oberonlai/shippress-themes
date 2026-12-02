<?php
/**
 * Title: Front: the mark comes last, ghost-word band
 * Slug: iroha-identity/front-ghost
 * Categories: iroha-identity
 * Keywords: studio, identity, naming
 * Viewport Width: 1440
 * Description: Home slate band with a giant moving ghost word and five statement lines
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ii-ghostband","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ii-ghostband"><!-- wp:html -->
<div class="ii-ghost__wrap sp-reveal sp-reveal--up" aria-hidden="true">
<div class="ii-ghost sp-marquee">
<div class="ii-ghost__group">name · system · mark ·</div>
<div class="ii-ghost__group">name · system · mark ·</div>
</div>
</div>
<!-- /wp:html -->

<!-- wp:html -->
<div class="ii-pins" aria-hidden="true"><span class="ii-pins__word">iroha</span><svg class="ii-pins__mark" viewBox="0 0 56 56" width="56" height="56" fill="none" stroke="#FFFFFF" stroke-width="2"><circle cx="28" cy="28" r="24"/><path d="M12 44 46 12" stroke-linecap="round"/></svg></div>
<!-- /wp:html -->

<!-- wp:group {"className":"ii-ghostband__in","layout":{"type":"default"}} -->
<div class="wp-block-group ii-ghostband__in"><!-- wp:heading {"level":2,"className":"ii-h2 ii-h2--light"} -->
<h2 class="wp-block-heading ii-h2 ii-h2--light"><?php echo esc_html( iroha_identity_t( 'ghost_h2' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"ii-lines sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group ii-lines sp-stagger"><!-- wp:paragraph {"className":"ii-line sp-reveal sp-reveal--up"} -->
<p class="ii-line sp-reveal sp-reveal--up"><?php echo esc_html( iroha_identity_t( 'line_1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-line sp-reveal sp-reveal--up"} -->
<p class="ii-line sp-reveal sp-reveal--up"><?php echo esc_html( iroha_identity_t( 'line_2' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-line sp-reveal sp-reveal--up"} -->
<p class="ii-line sp-reveal sp-reveal--up"><?php echo esc_html( iroha_identity_t( 'line_3' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-line sp-reveal sp-reveal--up"} -->
<p class="ii-line sp-reveal sp-reveal--up"><?php echo esc_html( iroha_identity_t( 'line_4' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ii-line sp-reveal sp-reveal--up"} -->
<p class="ii-line sp-reveal sp-reveal--up"><?php echo esc_html( iroha_identity_t( 'line_5' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<p class="ii-dots ii-dots--light" aria-hidden="true"><span class="ii-dot"></span><span class="ii-dot"></span></p>
<!-- /wp:html -->

<!-- wp:buttons {"className":"ii-chips"} -->
<div class="wp-block-buttons ii-chips"><!-- wp:button {"className":"ii-chip ii-chip--light"} -->
<div class="wp-block-button ii-chip ii-chip--light"><a class="wp-block-button__link wp-element-button" href="<?php echo iroha_identity_url( '/process/' ); ?>"><?php echo esc_html( iroha_identity_t( 'ghost_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
