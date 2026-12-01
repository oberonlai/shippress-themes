<?php
/**
 * Title: Newsletter: the intake letter with a subscribe form slot
 * Slug: ashiba-college/inner-newsletter
 * Categories: ashiba-college
 * Keywords: scaffolding, training, working at height
 * Viewport Width: 1440
 * Description: Newsletter page: what the intake letter holds, a subscribe form slot that opens the email app when no plugin is active, the monthly cadence and the privacy note.
 */
?>
<!-- wp:group {"className":"ac-phead","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-phead"><!-- wp:group {"className":"ac-in ac-phead__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-phead__in"><!-- wp:paragraph {"className":"ac-eyebrow ac-eyebrow--light"} -->
<p class="ac-eyebrow ac-eyebrow--light"><?php echo esc_html( ashiba_college_t( 'nl_eb' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"ac-h1 ac-h1--page"} -->
<h1 class="wp-block-heading ac-h1 ac-h1--page"><?php echo esc_html( ashiba_college_t( 'nl_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-lead__p"} -->
<p class="ac-lead__p"><?php echo esc_html( ashiba_college_t( 'nl_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-isec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-isec"><!-- wp:group {"className":"ac-in ac-split ac-split--photo","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-split ac-split--photo"><!-- wp:group {"className":"ac-split__t sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__t sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'nl1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'nl1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'nl1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-split__m","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__m"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"ac-photo ac-photo--32"} -->
<figure class="wp-block-image size-full ac-photo ac-photo--32"><img src="<?php echo ashiba_college_img( 'img-17-empty-classroom.webp' ); ?>" alt="<?php echo ashiba_college_a( 'alt_img17' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-formsec","tagName":"section","align":"full","anchor":"subscribe","layout":{"type":"default"}} -->
<section id="subscribe" class="wp-block-group alignfull ac-sec ac-formsec"><!-- wp:group {"className":"ac-in ac-formsec__in","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-formsec__in"><!-- wp:heading {"level":2,"className":"ac-h3"} -->
<h2 class="wp-block-heading ac-h3"><?php echo esc_html( ashiba_college_t( 'nl_fh' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'nl_fp' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"ac-formwrap","layout":{"type":"default"}} -->
<div class="wp-block-group ac-formwrap"><?php echo shippress_form_slot( array( 'kind' => 'newsletter', 'email' => ashiba_college_t( 'f_book_mail' ), 'label' => ashiba_college_t( 'forms_email' ), 'submit' => ashiba_college_t( 'forms_subscribe' ), 'notice' => ashiba_college_t( 'forms_mail_notice' ), 'subject' => ashiba_college_t( 'forms_mail_subject' ) ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-isec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-isec"><!-- wp:group {"className":"ac-in ac-split ac-split--half","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-split ac-split--half"><!-- wp:group {"className":"ac-split__t sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__t sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'nl2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'nl2_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-split__m ac-card2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__m ac-card2 sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'nl2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"ac-sec ac-isec ac-isec--panel","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull ac-sec ac-isec ac-isec--panel"><!-- wp:group {"className":"ac-in ac-split ac-split--half","layout":{"type":"default"}} -->
<div class="wp-block-group ac-in ac-split ac-split--half"><!-- wp:group {"className":"ac-split__t sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__t sp-reveal sp-reveal--up"><!-- wp:heading {"level":2,"className":"ac-h2"} -->
<h2 class="wp-block-heading ac-h2"><?php echo esc_html( ashiba_college_t( 'nl3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'nl3_p1' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"ac-split__m ac-card2 sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group ac-split__m ac-card2 sp-reveal sp-reveal--up"><!-- wp:paragraph {"className":"ac-p"} -->
<p class="ac-p"><?php echo esc_html( ashiba_college_t( 'nl3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
