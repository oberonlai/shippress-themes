<?php
/**
 * Title: Home: Yard Notes newsletter in an outline frame
 * Slug: kuren-college/front-notes
 * Categories: kuren-college
 * Keywords: crane, training, yard, course
 * Viewport Width: 1440
 * Description: An outline frame with the legend Yard Notes, a short text and the newsletter slot: an email field and a submit that opens your mail app when no plugin is active.
 */
?>
<!-- wp:group {"className":"kc-notes","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-notes"><!-- wp:group {"className":"kc-in","layout":{"type":"default"}} -->
<div class="wp-block-group kc-in"><!-- wp:group {"className":"kc-frame kc-frame--notes","layout":{"type":"default"}} -->
<div class="wp-block-group kc-frame kc-frame--notes"><!-- wp:paragraph {"className":"kc-card__legend"} -->
<p class="kc-card__legend"><?php echo esc_html( kuren_college_t( 'yn_legend' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"kc-notes__grid","layout":{"type":"default"}} -->
<div class="wp-block-group kc-notes__grid"><!-- wp:group {"className":"kc-notes__text","layout":{"type":"default"}} -->
<div class="wp-block-group kc-notes__text"><!-- wp:heading {"level":2,"className":"kc-h3 kc-h3--sm"} -->
<h2 class="wp-block-heading kc-h3 kc-h3--sm"><?php echo esc_html( kuren_college_t( 'yn_h2' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kc-body"} -->
<p class="kc-body"><?php echo esc_html( kuren_college_t( 'yn_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kc-notes__form","layout":{"type":"default"}} -->
<div class="wp-block-group kc-notes__form"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'office@kuren-college.example', 'label' => kuren_college_t( 'forms_email' ), 'submit' => kuren_college_t( 'forms_subscribe' ), 'notice' => kuren_college_t( 'forms_mail_notice' ), 'subject' => kuren_college_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
