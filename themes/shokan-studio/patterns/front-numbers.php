<?php
/**
 * Title: Home: numbers panel
 * Slug: shokan-studio/front-numbers
 * Categories: shokan-studio
 * Viewport Width: 1440
 * Description: Sunflower panel with four counted numerals in the grey-to-ink gradient.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-numbers","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-numbers">
<!-- wp:group {"className":"sk-numbers__panel","layout":{"type":"default"}} -->
<div class="wp-block-group sk-numbers__panel">
<!-- wp:html -->
<div class="sk-stripe sk-stripe--tl" aria-hidden="true"></div>
<div class="sk-stripe sk-stripe--br" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:heading {"className":"sk-h2 sk-h2--c"} -->
<h2 class="wp-block-heading sk-h2 sk-h2--c"><?php echo esc_html( shokan_studio_t( 'nu_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-nums","layout":{"type":"default"}} -->
<div class="wp-block-group sk-nums">
<!-- wp:group {"className":"sk-num","layout":{"type":"default"}} -->
<div class="wp-block-group sk-num">
<!-- wp:paragraph {"className":"sk-num__n sp-reveal sp-count"} -->
<p class="sk-num__n sp-reveal sp-count"><?php echo esc_html( shokan_studio_t( 'num1_n' ) ); ?><span class="sk-num__u"> <?php echo esc_html( shokan_studio_t( 'num1_u' ) ); ?></span></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-num__c"} -->
<p class="sk-num__c"><?php echo esc_html( shokan_studio_t( 'num1_c' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-num","layout":{"type":"default"}} -->
<div class="wp-block-group sk-num">
<!-- wp:paragraph {"className":"sk-num__n sp-reveal sp-count"} -->
<p class="sk-num__n sp-reveal sp-count"><?php echo esc_html( shokan_studio_t( 'num2_n' ) ); ?><span class="sk-num__u"> <?php echo esc_html( shokan_studio_t( 'num2_u' ) ); ?></span></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-num__c"} -->
<p class="sk-num__c"><?php echo esc_html( shokan_studio_t( 'num2_c' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-num","layout":{"type":"default"}} -->
<div class="wp-block-group sk-num">
<!-- wp:paragraph {"className":"sk-num__n sp-reveal sp-count"} -->
<p class="sk-num__n sp-reveal sp-count"><?php echo esc_html( shokan_studio_t( 'num3_n' ) ); ?><span class="sk-num__u"> <?php echo esc_html( shokan_studio_t( 'num3_u' ) ); ?></span></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-num__c"} -->
<p class="sk-num__c"><?php echo esc_html( shokan_studio_t( 'num3_c' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group --><!-- wp:group {"className":"sk-num","layout":{"type":"default"}} -->
<div class="wp-block-group sk-num">
<!-- wp:paragraph {"className":"sk-num__n sp-reveal sp-count"} -->
<p class="sk-num__n sp-reveal sp-count"><?php echo esc_html( shokan_studio_t( 'num4_n' ) ); ?><span class="sk-num__u"> <?php echo esc_html( shokan_studio_t( 'num4_u' ) ); ?></span></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-num__c"} -->
<p class="sk-num__c"><?php echo esc_html( shokan_studio_t( 'num4_c' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
