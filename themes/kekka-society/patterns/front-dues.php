<?php
/**
 * Title: Home: membership and dues table
 * Slug: kekka-society/front-dues
 * Categories: kekka-society
 * Inserter: no
 * Viewport Width: 1440
 * Description: White ground: a tabbed sheet with the six-row dues table (tier, what is included, price) and one text link to apply.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"dues","align":"full","className":"kk-sec kk-sec--white","layout":{"type":"default"}} -->
<section id="dues" class="wp-block-group alignfull kk-sec kk-sec--white"><!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:group {"className":"kk-sheet","layout":{"type":"default"}} -->
<div class="wp-block-group kk-sheet"><!-- wp:paragraph {"className":"kk-tab"} -->
<p class="kk-tab"><?php echo esc_html( kekka_society_t( 'tab_dues' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kk-h2"} -->
<h2 class="wp-block-heading kk-h2"><?php echo esc_html( kekka_society_t( 'dues_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:html -->
<table class="kk-dues"><thead><tr><th scope="col"><?php echo esc_html( kekka_society_t( 'dues_c1' ) ); ?></th><th scope="col"><?php echo esc_html( kekka_society_t( 'dues_c2' ) ); ?></th><th scope="col" class="kk-dues__p"><?php echo esc_html( kekka_society_t( 'dues_c3' ) ); ?></th></tr></thead><tbody><tr><th scope="row"><?php echo esc_html( kekka_society_t( 'due1_t' ) ); ?></th><td><?php echo esc_html( kekka_society_t( 'due1_x' ) ); ?></td><td class="kk-dues__p"><?php echo esc_html( kekka_society_t( 'due1_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( kekka_society_t( 'due2_t' ) ); ?></th><td><?php echo esc_html( kekka_society_t( 'due2_x' ) ); ?></td><td class="kk-dues__p"><?php echo esc_html( kekka_society_t( 'due2_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( kekka_society_t( 'due3_t' ) ); ?></th><td><?php echo esc_html( kekka_society_t( 'due3_x' ) ); ?></td><td class="kk-dues__p"><?php echo esc_html( kekka_society_t( 'due3_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( kekka_society_t( 'due4_t' ) ); ?></th><td><?php echo esc_html( kekka_society_t( 'due4_x' ) ); ?></td><td class="kk-dues__p"><?php echo esc_html( kekka_society_t( 'due4_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( kekka_society_t( 'due5_t' ) ); ?></th><td><?php echo esc_html( kekka_society_t( 'due5_x' ) ); ?></td><td class="kk-dues__p"><?php echo esc_html( kekka_society_t( 'due5_p' ) ); ?></td></tr><tr><th scope="row"><?php echo esc_html( kekka_society_t( 'due6_t' ) ); ?></th><td><?php echo esc_html( kekka_society_t( 'due6_x' ) ); ?></td><td class="kk-dues__p"><?php echo esc_html( kekka_society_t( 'due6_p' ) ); ?></td></tr></tbody></table>
<!-- /wp:html --><!-- wp:paragraph {"className":"kk-dues__note"} -->
<p class="kk-dues__note"><?php echo esc_html( kekka_society_t( 'dues_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<a class="kk-textlink" href="/apply/"><?php echo esc_html( kekka_society_t( 'cta_apply2' ) ); ?> →</a>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
