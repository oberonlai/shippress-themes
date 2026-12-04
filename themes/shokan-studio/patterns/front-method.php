<?php
/**
 * Title: Home: the thirty-day map
 * Slug: shokan-studio/front-method
 * Categories: shokan-studio
 * Viewport Width: 1440
 * Description: A framed node-map window on a dot grid with right-angle connectors, a branch that rejoins, an Exit node and an inspector column.
 */
?>
<!-- wp:group {"tagName":"section","className":"sk-method","layout":{"type":"default"}} -->
<section class="wp-block-group sk-method" id="method">
<!-- wp:group {"className":"sk-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wrap">
<!-- wp:heading {"className":"sk-h2 sk-h2--c"} -->
<h2 class="wp-block-heading sk-h2 sk-h2--c"><?php echo esc_html( shokan_studio_t( 'mt_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-lead"} -->
<p class="sk-lead"><?php echo esc_html( shokan_studio_t( 'mt_lead' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"align":"wide","className":"sk-window","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide sk-window">
<!-- wp:group {"className":"sk-window__bar","layout":{"type":"default"}} -->
<div class="wp-block-group sk-window__bar">
<!-- wp:paragraph {"className":"sk-window__title"} -->
<p class="sk-window__title"><?php echo esc_html( shokan_studio_t( 'mt_title' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-keys","layout":{"type":"default"}} -->
<div class="wp-block-group sk-keys">
<!-- wp:paragraph {"className":"sk-key sk-key--rewrite"} -->
<p class="sk-key sk-key--rewrite"><?php echo esc_html( shokan_studio_t( 'mt_k1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-key sk-key--kept"} -->
<p class="sk-key sk-key--kept"><?php echo esc_html( shokan_studio_t( 'mt_k2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-key sk-key--new"} -->
<p class="sk-key sk-key--new"><?php echo esc_html( shokan_studio_t( 'mt_k3' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-window__body","layout":{"type":"default"}} -->
<div class="wp-block-group sk-window__body">
<!-- wp:group {"className":"sk-canvas","layout":{"type":"default"}} -->
<div class="wp-block-group sk-canvas">
<!-- wp:group {"className":"sk-flow","layout":{"type":"default"}} -->
<div class="wp-block-group sk-flow">
<!-- wp:group {"className":"sk-seg sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sk-seg sp-stagger">
<!-- wp:group {"className":"sk-node sk-node--kept sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--kept sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd1_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd1_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-node sk-node--rewrite sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--rewrite sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd2_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd2_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-node sk-node--kept sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--kept sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd3_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd3_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-branch sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sk-branch sp-stagger">
<!-- wp:group {"className":"sk-node sk-node--rewrite sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--rewrite sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd4_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd4_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-node sk-node--new sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--new sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd5_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd5_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-join","layout":{"type":"default"}} -->
<div class="wp-block-group sk-join"></div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-seg sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group sk-seg sp-stagger">
<!-- wp:group {"className":"sk-node sk-node--new sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--new sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd6_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd6_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-node sk-node--rewrite sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--rewrite sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd7_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd7_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-node sk-node--rewrite sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--rewrite sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd8_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd8_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-node sk-node--kept sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--kept sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd9_t' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-node__s"} -->
<p class="sk-node__s"><?php echo esc_html( shokan_studio_t( 'nd9_s' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-node sk-node--exit sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group sk-node sk-node--exit sp-reveal sp-reveal--up">
<!-- wp:paragraph {"className":"sk-node__t"} -->
<p class="sk-node__t"><?php echo esc_html( shokan_studio_t( 'nd_exit' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-inspector","layout":{"type":"default"}} -->
<div class="wp-block-group sk-inspector">
<!-- wp:heading {"className":"sk-h3 sk-h3--s","level":3} -->
<h3 class="wp-block-heading sk-h3 sk-h3--s"><?php echo esc_html( shokan_studio_t( 'mt_insp' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-step"} -->
<p class="sk-step"><strong><?php echo esc_html( shokan_studio_t( 'mt_s0_n' ) ); ?></strong> <?php echo esc_html( shokan_studio_t( 'mt_s0_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-step"} -->
<p class="sk-step"><strong><?php echo esc_html( shokan_studio_t( 'mt_s1_n' ) ); ?></strong> <?php echo esc_html( shokan_studio_t( 'mt_s1_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-step"} -->
<p class="sk-step"><strong><?php echo esc_html( shokan_studio_t( 'mt_s2_n' ) ); ?></strong> <?php echo esc_html( shokan_studio_t( 'mt_s2_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-step"} -->
<p class="sk-step"><strong><?php echo esc_html( shokan_studio_t( 'mt_s3_n' ) ); ?></strong> <?php echo esc_html( shokan_studio_t( 'mt_s3_p' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
