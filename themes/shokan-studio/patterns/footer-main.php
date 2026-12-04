<?php
/**
 * Title: Footer: studio details and newsletter
 * Slug: shokan-studio/footer-main
 * Categories: shokan-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink footer with studio details, link columns and the newsletter form slot.
 */
?>
<!-- wp:group {"align":"full","className":"sk-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull sk-footer">
<!-- wp:group {"className":"sk-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group sk-footer__grid">
<!-- wp:group {"className":"sk-footer__brand","layout":{"type":"default"}} -->
<div class="wp-block-group sk-footer__brand">
<!-- wp:paragraph {"className":"sk-fwordmark"} -->
<p class="sk-fwordmark"><?php echo esc_html( shokan_studio_t( 'ft_wm' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-fp"} -->
<p class="sk-fp"><?php echo esc_html( shokan_studio_t( 'ft_addr' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-fp"} -->
<p class="sk-fp"><?php echo esc_html( shokan_studio_t( 'ft_hours' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-fp"} -->
<p class="sk-fp"><?php echo esc_html( shokan_studio_t( 'ft_intro' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-fp"} -->
<p class="sk-fp"><a href="tel:+002077140392"><?php echo esc_html( shokan_studio_t( 'ft_tel' ) ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"sk-fp"} -->
<p class="sk-fp"><a href="mailto:hello@shokan-studio.example"><?php echo esc_html( shokan_studio_t( 'ft_mail' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sk-fcol">
<!-- wp:heading {"className":"sk-fh","level":3} -->
<h3 class="wp-block-heading sk-fh"><?php echo esc_html( shokan_studio_t( 'ft_h1' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/about/"><?php echo esc_html( shokan_studio_t( 'ft_l1_0' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/method/"><?php echo esc_html( shokan_studio_t( 'ft_l1_1' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/teardowns/"><?php echo esc_html( shokan_studio_t( 'ft_l1_2' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sk-fcol">
<!-- wp:heading {"className":"sk-fh","level":3} -->
<h3 class="wp-block-heading sk-fh"><?php echo esc_html( shokan_studio_t( 'ft_h2' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/pricing/"><?php echo esc_html( shokan_studio_t( 'ft_l2_0' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/request/"><?php echo esc_html( shokan_studio_t( 'ft_l2_1' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/contact/"><?php echo esc_html( shokan_studio_t( 'ft_l2_2' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-fcol","layout":{"type":"default"}} -->
<div class="wp-block-group sk-fcol">
<!-- wp:heading {"className":"sk-fh","level":3} -->
<h3 class="wp-block-heading sk-fh"><?php echo esc_html( shokan_studio_t( 'ft_h3' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/journal/"><?php echo esc_html( shokan_studio_t( 'ft_l3_0' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/newsletter/"><?php echo esc_html( shokan_studio_t( 'ft_l3_1' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/privacy/"><?php echo esc_html( shokan_studio_t( 'ft_l3_2' ) ); ?></a></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-fl"} -->
<p class="sk-fl"><a href="/terms/"><?php echo esc_html( shokan_studio_t( 'ft_l3_3' ) ); ?></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-fnews","layout":{"type":"default"}} -->
<div class="wp-block-group sk-fnews">
<!-- wp:heading {"className":"sk-fh","level":3} -->
<h3 class="wp-block-heading sk-fh"><?php echo esc_html( shokan_studio_t( 'newsletter_title' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"sk-fp"} -->
<p class="sk-fp"><?php echo esc_html( shokan_studio_t( 'newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@shokan-studio.example',
	'label'   => shokan_studio_t( 'forms_email' ),
	'submit'  => shokan_studio_t( 'forms_subscribe' ),
	'notice'  => shokan_studio_t( 'forms_mail_notice' ),
	'subject' => shokan_studio_t( 'forms_mail_subject' ),
) ); ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-footer__base","layout":{"type":"default"}} -->
<div class="wp-block-group sk-footer__base">
<!-- wp:paragraph {"className":"sk-fp sk-fp--s"} -->
<p class="sk-fp sk-fp--s"><?php echo esc_html( shokan_studio_t( 'ft_copy' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
