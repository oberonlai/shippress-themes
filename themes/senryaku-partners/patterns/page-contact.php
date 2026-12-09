<?php
/**
 * Title: Page: contact
 * Slug: senryaku-partners/page-contact
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Contact: seam head with the canal-desk photo, studio address, desk hours, phone and emails, how to get there, and the contact form slot with the mailto fallback.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ih","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ih">
<!-- wp:group {"className":"sk-ih__stage","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__stage">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-ih__photo"} -->
<figure class="wp-block-image size-full sk-ih__photo"><img src="<?php echo senryaku_partners_img( 'img-15.webp' ); ?>" alt="<?php echo senryaku_partners_a( 'alt_img15' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:html -->
<div class="sk-ih__field" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-ih__ink","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__ink">
<!-- wp:heading {"level":1,"className":"sk-h1"} -->
<h1 class="wp-block-heading sk-h1"><?php echo esc_html( senryaku_partners_t( 'ct_title' ) ); ?></h1>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-ih__light","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__light">
<!-- wp:html -->
<p class="sk-h1" aria-hidden="true"><?php echo esc_html( senryaku_partners_t( 'ct_title' ) ); ?></p>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-in sk-ih__lede","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-ih__lede">
<!-- wp:paragraph {"className":"sk-lede"} -->
<p class="sk-lede"><?php echo esc_html( senryaku_partners_t( 'ct_intro' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-irow","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-irow">
<!-- wp:group {"className":"sk-in sk-irow__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-irow__in">
<!-- wp:heading {"level":2,"className":"sk-h2 sk-irow__h"} -->
<h2 class="wp-block-heading sk-h2 sk-irow__h"><?php echo esc_html( senryaku_partners_t( 'ct_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-irow__b","layout":{"type":"default"}} -->
<div class="wp-block-group sk-irow__b">
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'ct_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'ct_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-irow","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-irow">
<!-- wp:group {"className":"sk-in sk-irow__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-irow__in">
<!-- wp:heading {"level":2,"className":"sk-h2 sk-irow__h"} -->
<h2 class="wp-block-heading sk-h2 sk-irow__h"><?php echo esc_html( senryaku_partners_t( 'ct_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-irow__b","layout":{"type":"default"}} -->
<div class="wp-block-group sk-irow__b">
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'ct_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'ct_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-formsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-formsec">
<!-- wp:group {"className":"sk-in sk-formsec__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-formsec__in">
<!-- wp:heading {"level":2,"className":"sk-h2"} -->
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( senryaku_partners_t( 'ct_form_h' ) ); ?></h2>
<!-- /wp:heading -->
<?php
ob_start(); ?>
<a class="wp-element-button" href="mailto:hello@senryaku-partners.example?subject=<?php echo rawurlencode( senryaku_partners_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( senryaku_partners_t( 'contact_email' ) ); ?></a>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
