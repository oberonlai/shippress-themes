<?php
/**
 * Title: Front: the closing call to action and the waitlist
 * Slug: senryaku-partners/front-close
 * Categories: senryaku-partners
 * Inserter: no
 * Viewport Width: 1440
 * Description: Ink slab: the heading, one line, the query-bar call to action on dark, then the waitlist row with a newsletter form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"book","className":"sk-close","layout":{"type":"default"}} -->
<section id="book" class="wp-block-group alignfull sk-close"><!-- wp:group {"className":"sk-in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-in"><!-- wp:heading {"fontSize":"x-large","className":"sk-close__h"} -->
<h2 class="wp-block-heading sk-close__h has-x-large-font-size"><?php echo esc_html( senryaku_partners_t( 'close_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-close__p"} -->
<p class="sk-close__p"><?php echo esc_html( senryaku_partners_t( 'close_p' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"sk-qbar","layout":{"type":"default"}} -->
<div class="wp-block-group sk-qbar"><!-- wp:html -->
<svg class="sk-qbar__g" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><rect x="1" y="1" width="18" height="18"/><path d="M13 1 7 19"/></svg>
<!-- /wp:html --><!-- wp:paragraph {"className":"sk-qbar__t"} -->
<p class="sk-qbar__t"><?php echo esc_html( senryaku_partners_t( 'close_bar' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"sk-qbar__btn"} -->
<div class="wp-block-buttons sk-qbar__btn"><!-- wp:button {"className":"sk-btn-bar"} -->
<div class="wp-block-button sk-btn-bar"><a class="wp-block-button__link wp-element-button" href="/book/"><?php echo esc_html( senryaku_partners_t( 'cta_book' ) ); ?> →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- wp:group {"className":"sk-wl","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wl"><!-- wp:group {"className":"sk-wl__t","layout":{"type":"default"}} -->
<div class="wp-block-group sk-wl__t"><!-- wp:heading {"level":3,"className":"sk-wl__h"} -->
<h3 class="wp-block-heading sk-wl__h"><?php echo esc_html( senryaku_partners_t( 'wl_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"sk-wl__p"} -->
<p class="sk-wl__p"><?php echo esc_html( senryaku_partners_t( 'wl_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => 'sprints@senryaku-partners.example', 'label' => senryaku_partners_t( 'forms_email' ), 'submit' => senryaku_partners_t( 'forms_subscribe' ), 'notice' => senryaku_partners_t( 'forms_mail_notice' ), 'subject' => senryaku_partners_t( 'forms_mail_subject' ) ) ); ?>
</div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
