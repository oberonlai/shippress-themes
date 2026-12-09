<?php
/**
 * Title: Page: waitlist
 * Slug: senryaku-partners/page-newsletter
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Waitlist page for The Seam: head, what the letter holds and the newsletter form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"sk-ihead","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-ihead"><!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:heading {"level":1,"fontSize":"xx-large","className":"sk-h1"} -->
<h1 class="wp-block-heading sk-h1 has-xx-large-font-size"><?php echo esc_html( senryaku_partners_t( 'nav_waitlist' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-lede"} -->
<p class="sk-lede"><?php echo esc_html( senryaku_partners_t( 'wl_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","align":"full","className":"sk-sec sk-formsec","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull sk-sec sk-formsec"><!-- wp:group {"className":"sk-in sk-formsec__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in sk-formsec__in">
<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'sprints@senryaku-partners.example', 'label' => senryaku_partners_t( 'forms_email' ), 'submit' => senryaku_partners_t( 'forms_subscribe' ), 'notice' => senryaku_partners_t( 'forms_mail_notice' ), 'subject' => senryaku_partners_t( 'forms_mail_subject' ) ) ); ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
