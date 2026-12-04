<?php
/**
 * Title: Footer: night footer
 * Slug: sousa-studio/footer-main
 * Categories: sousa-studio
 * Keywords: footer
 * Viewport Width: 1440
 * Inserter: no
 * Description: Address, hours, menu and the Release notes newsletter slot on night.
 */
?>
<!-- wp:group {"className":"ss-footer ss-dark","layout":{"type":"default"}} -->
<div class="wp-block-group ss-footer ss-dark"><!-- wp:group {"className":"ss-wrap ss-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap ss-footer__grid"><!-- wp:html -->
<div class="ss-fcol"><p class="ss-brand ss-brand--f">Sousa Studio</p><p>Studio 4B, 31 Calder Quay<br>Northmere</p><p><a href="mailto:hello@sousa-studio.example">hello@sousa-studio.example</a><br>+31 20 000 0317</p></div>
<div class="ss-fcol"><p class="ss-fh"><?php echo esc_html( sousa_studio_t( 'x6a7e7316' ) ); ?></p><p><?php echo esc_html( sousa_studio_t( 'x16c87a7a' ) ); ?><br><?php echo esc_html( sousa_studio_t( 'x1cfa947f' ) ); ?><br><?php echo esc_html( sousa_studio_t( 'x98e915d7' ) ); ?><br><?php echo esc_html( sousa_studio_t( 'x567ed0dc' ) ); ?></p></div>
<div class="ss-fcol"><p class="ss-fh"><?php echo esc_html( sousa_studio_t( 'x8bc227fe' ) ); ?></p><ul><li><a href="<?php echo sousa_studio_url( '/work/' ); ?>"><?php echo esc_html( sousa_studio_t( 'x0f926353' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/engagements/' ); ?>"><?php echo esc_html( sousa_studio_t( 'x3a94d54c' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/process/' ); ?>"><?php echo esc_html( sousa_studio_t( 'xb6ec7abe' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/about/' ); ?>"><?php echo esc_html( sousa_studio_t( 'x8bc227fe' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/journal/' ); ?>"><?php echo esc_html( sousa_studio_t( 'x6b2b5614' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/start-a-brief/' ); ?>"><?php echo esc_html( sousa_studio_t( 'x0b29be7d' ) ); ?></a></li><li><a href="<?php echo sousa_studio_url( '/contact/' ); ?>"><?php echo esc_html( sousa_studio_t( 'xbbaff128' ) ); ?></a></li></ul></div>
<div class="ss-fcol ss-fcol--news"><p class="ss-fh"><?php echo esc_html( sousa_studio_t( 'x7d0ee6fe' ) ); ?></p><p><?php echo esc_html( sousa_studio_t( 'xe81bb17b' ) ); ?></p>
<!-- /wp:html -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@sousa-studio.example',
	'label'   => sousa_studio_t( 'forms_email' ),
	'submit'  => sousa_studio_t( 'forms_subscribe' ),
	'notice'  => sousa_studio_t( 'forms_mail_notice' ),
	'subject' => sousa_studio_t( 'forms_mail_subject' ),
) ); ?>
<!-- wp:html -->
</div>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"ss-wrap ss-footer__base","layout":{"type":"default"}} -->
<div class="wp-block-group ss-wrap ss-footer__base"><!-- wp:paragraph -->
<p>&copy; 2026 Sousa Studio &middot; <?php echo esc_html( sousa_studio_t( 'xc5f29bb3' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
