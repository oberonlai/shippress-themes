<?php
/**
 * Title: Home: why ordinary, a narrow narrative column
 * Slug: kurashi-clinic/front-why
 * Categories: kurashi-clinic
 * Keywords: clinic, occupational therapy, narrative
 * Viewport Width: 1440
 * Description: A section word with a hairline-flanked sub-label, then a centred 680px column of three narrative paragraphs and a two-tone half rule that wipes in.
 */
?>
<!-- wp:group {"className":"kc-sec kc-why","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-sec kc-why"><!-- wp:group {"className":"kc-in kc-wordhead","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in kc-wordhead"><!-- wp:heading {"className":"kc-word"} -->
<h2 class="wp-block-heading kc-word"><?php echo esc_html( kurashi_clinic_t( 'why_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-wordsub"} -->
<p class="kc-wordsub"><?php echo esc_html( kurashi_clinic_t( 'why_sub' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-why__col","layout":{"type":"default"}} -->
<div class="wp-block-group kc-why__col"><!-- wp:paragraph {"className":"kc-lead"} -->
<p class="kc-lead"><?php echo esc_html( kurashi_clinic_t( 'why_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'why_p2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph -->
<p><?php echo esc_html( kurashi_clinic_t( 'why_p3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:html -->
<div class="kc-half sp-reveal sp-reveal--wipe" aria-hidden="true"><span class="kc-half__l"></span><span class="kc-half__r"></span></div>
<!-- /wp:html -->
