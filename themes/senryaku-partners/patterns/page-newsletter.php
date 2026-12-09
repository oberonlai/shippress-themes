<?php
/**
 * Title: Page: waitlist
 * Slug: senryaku-partners/page-newsletter
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Waitlist for The Seam: seam head, what the letter holds, the newsletter form slot and what we keep.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ih","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ih">
<!-- wp:group {"className":"sk-ih__stage","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__stage">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sk-ih__photo"} -->
<figure class="wp-block-image size-full sk-ih__photo"><img src="<?php echo senryaku_partners_img( 'img-16.webp' ); ?>" alt="<?php echo senryaku_partners_a( 'alt_img16' ); ?>"/></figure>
<!-- /wp:image -->
<!-- wp:html -->
<div class="sk-ih__field" aria-hidden="true"></div>
<!-- /wp:html -->
<!-- wp:group {"className":"sk-ih__ink","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__ink">
<!-- wp:heading {"level":1,"className":"sk-h1"} -->
<h1 class="wp-block-heading sk-h1"><?php echo esc_html( senryaku_partners_t( 'wt_title' ) ); ?></h1>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-ih__light","layout":{"type":"default"}} -->
<div class="wp-block-group sk-ih__light">
<!-- wp:html -->
<p class="sk-h1" aria-hidden="true"><?php echo esc_html( senryaku_partners_t( 'wt_title' ) ); ?></p>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-in sk-ih__lede","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-ih__lede">
<!-- wp:paragraph {"className":"sk-lede"} -->
<p class="sk-lede"><?php echo esc_html( senryaku_partners_t( 'wt_intro' ) ); ?></p>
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
<h2 class="wp-block-heading sk-h2 sk-irow__h"><?php echo esc_html( senryaku_partners_t( 'wt_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-irow__b","layout":{"type":"default"}} -->
<div class="wp-block-group sk-irow__b">
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'wt_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'wt_s1_p2' ) ); ?></p>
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
<h2 class="wp-block-heading sk-h2"><?php echo esc_html( senryaku_partners_t( 'forms_subscribe' ) ); ?></h2>
<!-- /wp:heading -->
<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'sprints@senryaku-partners.example', 'label' => senryaku_partners_t( 'forms_email' ), 'submit' => senryaku_partners_t( 'forms_subscribe' ), 'notice' => senryaku_partners_t( 'forms_mail_notice' ), 'subject' => senryaku_partners_t( 'forms_mail_subject' ) ) ); ?>
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-irow","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-irow">
<!-- wp:group {"className":"sk-in sk-irow__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-irow__in">
<!-- wp:heading {"level":2,"className":"sk-h2 sk-irow__h"} -->
<h2 class="wp-block-heading sk-h2 sk-irow__h"><?php echo esc_html( senryaku_partners_t( 'wt_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"sk-irow__b","layout":{"type":"default"}} -->
<div class="wp-block-group sk-irow__b">
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'wt_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html( senryaku_partners_t( 'wt_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
