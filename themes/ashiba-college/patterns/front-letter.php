<?php
/**
 * Title: Home: group enquiry and the intake letter
 * Slug: ashiba-college/front-letter
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: A grey band split in two by a hairline: a group enquiry with a mailto button on the left, the intake letter with the newsletter form slot on the right.
 */
?>
<!-- wp:group {"className":"ac-sec ac-letter","tagName":"section","align":"full","anchor":"letter","layout":{"type":"default"}} -->
<section id="letter" class="wp-block-group alignfull ac-sec ac-letter"><!-- wp:group {"className":"ac-in ac-letter__grid","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-letter__grid"><!-- wp:group {"className":"ac-letter__a","layout":{"type":"default"}} -->
<div class="wp-block-group ac-letter__a"><!-- wp:heading {"level":2,"className":"ac-h3"} -->
<h2 class="wp-block-heading ac-h3"><?php echo esc_html( ashiba_college_t( 'enq_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'enq_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"ac-pillrow"} -->
<div class="wp-block-buttons ac-pillrow"><!-- wp:button {"className":"ac-btn ac-btn--olive"} -->
<div class="wp-block-button ac-btn ac-btn--olive"><a class="wp-block-button__link wp-element-button" href="mailto:<?php echo esc_attr( ashiba_college_t( 'f_book_mail' ) ); ?>?subject=<?php echo rawurlencode( ashiba_college_t( 'forms_contact_subject' ) ); ?>"><?php echo esc_html( ashiba_college_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-letter__b","layout":{"type":"default"}} -->
<div class="wp-block-group ac-letter__b"><!-- wp:heading {"level":2,"className":"ac-h3"} -->
<h2 class="wp-block-heading ac-h3"><?php echo esc_html( ashiba_college_t( 'letter_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'letter_p' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ac-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group ac-letter__form"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => ashiba_college_t( 'f_book_mail' ), 'label' => ashiba_college_t( 'forms_email' ), 'submit' => ashiba_college_t( 'forms_subscribe' ), 'notice' => ashiba_college_t( 'forms_mail_notice' ), 'subject' => ashiba_college_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
