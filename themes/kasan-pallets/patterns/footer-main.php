<?php
/**
 * Title: Footer: dark ground with address, links and legal
 * Slug: kasan-pallets/footer-main
 * Categories: kasan-pallets
 * Keywords: pallet pool, depot, landing
 * Viewport Width: 1440
 * Inserter: no
 * Description: Dark olive-black footer: wordmark, address and hours, three link columns and the copyright line.
 */
?>
<!-- wp:group {"className":"kp-footer","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kp-footer"><!-- wp:group {"className":"kp-in kp-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in kp-footer__grid"><!-- wp:group {"className":"kp-footer__col kp-footer__col--brand","layout":{"type":"default"}} -->
<div class="wp-block-group kp-footer__col kp-footer__col--brand"><!-- wp:html -->
<a class="kp-brand kp-brand--light" href="<?php echo kasan_pallets_url( '/' ); ?>" aria-label="<?php echo kasan_pallets_a( 'home_label' ); ?>"><span class="kp-brand__mark" aria-hidden="true"><svg viewBox="0 0 18 15" width="18" height="15" focusable="false"><rect x="0" y="0" width="18" height="3" fill="#C9D1C0"/><rect x="0" y="6" width="4" height="3" fill="#C9D1C0"/><rect x="7" y="6" width="4" height="3" fill="#C9D1C0"/><rect x="14" y="6" width="4" height="3" fill="#C9D1C0"/><rect x="0" y="12" width="18" height="3" fill="#C9D1C0"/></svg></span><span class="kp-brand__txt"><span class="kp-brand__name"><?php echo esc_html( kasan_pallets_t( 'wm_name' ) ); ?></span><span class="kp-brand__sub"><?php echo esc_html( kasan_pallets_t( 'wm_sub' ) ); ?></span></span></a>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><?php echo esc_html( kasan_pallets_t( 'f_addr' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><a href="mailto:hello@kasan-pallets.example"><?php echo esc_html( kasan_pallets_t( 'f_email' ) ); ?></a> · <?php echo esc_html( kasan_pallets_t( 'phone' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><?php echo esc_html( kasan_pallets_t( 'f_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-footer__col"><!-- wp:heading {"level":3,"className":"kp-footer__h"} -->
<h3 class="wp-block-heading kp-footer__h"><?php echo esc_html( kasan_pallets_t( 'f_pool_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/pallet-types/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_types' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/open-an-account/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_open' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/fees/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_fees' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/depots/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_depots' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/accounts/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_accounts' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-footer__col"><!-- wp:heading {"level":3,"className":"kp-footer__h"} -->
<h3 class="wp-block-heading kp-footer__h"><?php echo esc_html( kasan_pallets_t( 'f_co_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/about/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_about' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/yard-notes/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_notes' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/newsletter/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_wait' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/contact/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_contact' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-footer__col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-footer__col"><!-- wp:heading {"level":3,"className":"kp-footer__h"} -->
<h3 class="wp-block-heading kp-footer__h"><?php echo esc_html( kasan_pallets_t( 'f_legal_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/privacy/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_privacy' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kp-flink"} -->
<p class="kp-flink"><a href="<?php echo kasan_pallets_url( '/terms/' ); ?>"><?php echo esc_html( kasan_pallets_t( 'f_terms' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"kp-in kp-footer__bar","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in kp-footer__bar"><!-- wp:paragraph {"className":"kp-fsmall"} -->
<p class="kp-fsmall"><?php echo esc_html( kasan_pallets_t( 'f_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
