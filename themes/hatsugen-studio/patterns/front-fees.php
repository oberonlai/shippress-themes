<?php
/**
 * Title: Home: formats and fees
 * Slug: hatsugen-studio/front-fees
 * Categories: hatsugen-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Paper band: full-width price table of six formats (length, price right-aligned, never clipped), one note and a slot bar.
 */
?>
<!-- wp:group {"anchor":"fees","tagName":"section","align":"full","className":"hs-sec hs-sec--paper hs-sec--fees","layout":{"type":"default"}} -->
<section id="fees" class="wp-block-group alignfull hs-sec hs-sec--paper hs-sec--fees"><!-- wp:group {"className":"hs-in","layout":{"type":"default"}} -->
<div class="wp-block-group hs-in"><!-- wp:group {"className":"hs-head hs-head--paper","layout":{"type":"default"}} -->
<div class="wp-block-group hs-head hs-head--paper"><!-- wp:heading {"className":"hs-head__t"} -->
<h2 class="wp-block-heading hs-head__t"><?php echo esc_html( hatsugen_studio_t( 'fees_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"hs-head__sub"} -->
<p class="hs-head__sub"><?php echo esc_html( hatsugen_studio_t( 'fees_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:html -->
<div class="hs-fees"><table class="hs-fee-table"><thead><tr><th scope="col"><?php echo esc_html( hatsugen_studio_t( 'fee_col1' ) ); ?></th><th scope="col"><?php echo esc_html( hatsugen_studio_t( 'fee_col2' ) ); ?></th><th scope="col"><?php echo esc_html( hatsugen_studio_t( 'fee_col3' ) ); ?></th></tr></thead><tbody><tr><th scope="row"><span class="hs-fee__n"><?php echo esc_html( hatsugen_studio_t( 'fee1_n' ) ); ?></span><span class="hs-fee__d"><?php echo esc_html( hatsugen_studio_t( 'fee1_d' ) ); ?></span></th><td class="hs-fee__l"><?php echo esc_html( hatsugen_studio_t( 'fee1_l' ) ); ?></td><td class="hs-fee__p"><?php echo esc_html( hatsugen_studio_t( 'fee1_p' ) ); ?></td></tr><tr><th scope="row"><span class="hs-fee__n"><?php echo esc_html( hatsugen_studio_t( 'fee2_n' ) ); ?></span><span class="hs-fee__d"><?php echo esc_html( hatsugen_studio_t( 'fee2_d' ) ); ?></span></th><td class="hs-fee__l"><?php echo esc_html( hatsugen_studio_t( 'fee2_l' ) ); ?></td><td class="hs-fee__p"><?php echo esc_html( hatsugen_studio_t( 'fee2_p' ) ); ?></td></tr><tr><th scope="row"><span class="hs-fee__n"><?php echo esc_html( hatsugen_studio_t( 'fee3_n' ) ); ?></span><span class="hs-fee__d"><?php echo esc_html( hatsugen_studio_t( 'fee3_d' ) ); ?></span></th><td class="hs-fee__l"><?php echo esc_html( hatsugen_studio_t( 'fee3_l' ) ); ?></td><td class="hs-fee__p"><?php echo esc_html( hatsugen_studio_t( 'fee3_p' ) ); ?></td></tr><tr><th scope="row"><span class="hs-fee__n"><?php echo esc_html( hatsugen_studio_t( 'fee4_n' ) ); ?></span><span class="hs-fee__d"><?php echo esc_html( hatsugen_studio_t( 'fee4_d' ) ); ?></span></th><td class="hs-fee__l"><?php echo esc_html( hatsugen_studio_t( 'fee4_l' ) ); ?></td><td class="hs-fee__p"><?php echo esc_html( hatsugen_studio_t( 'fee4_p' ) ); ?></td></tr><tr><th scope="row"><span class="hs-fee__n"><?php echo esc_html( hatsugen_studio_t( 'fee5_n' ) ); ?></span><span class="hs-fee__d"><?php echo esc_html( hatsugen_studio_t( 'fee5_d' ) ); ?></span></th><td class="hs-fee__l"><?php echo esc_html( hatsugen_studio_t( 'fee5_l' ) ); ?></td><td class="hs-fee__p"><?php echo esc_html( hatsugen_studio_t( 'fee5_p' ) ); ?></td></tr><tr><th scope="row"><span class="hs-fee__n"><?php echo esc_html( hatsugen_studio_t( 'fee6_n' ) ); ?></span><span class="hs-fee__d"><?php echo esc_html( hatsugen_studio_t( 'fee6_d' ) ); ?></span></th><td class="hs-fee__l"><?php echo esc_html( hatsugen_studio_t( 'fee6_l' ) ); ?></td><td class="hs-fee__p"><?php echo esc_html( hatsugen_studio_t( 'fee6_p' ) ); ?></td></tr></tbody></table></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"hs-note"} -->
<p class="hs-note"><?php echo esc_html( hatsugen_studio_t( 'fees_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"hs-fees__cta","layout":{"type":"default"}} -->
<div class="wp-block-group hs-fees__cta"><!-- wp:html -->
<a class="hs-slot" href="/booking/"><span class="hs-slot__label"><?php echo esc_html( hatsugen_studio_t( 'slot_book' ) ); ?></span><span class="hs-slot__disc" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" focusable="false"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span><span class="hs-slot__track" aria-hidden="true"><i></i></span><span class="hs-slot__go"><?php echo esc_html( hatsugen_studio_t( 'cta_book' ) ); ?></span></a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
