<?php
/**
 * Title: Front: field notes and letter
 * Slug: madoguchi-studio/front-notes
 * Categories: madoguchi-studio
 * Inserter: no
 * Viewport Width: 1440
 * Description: Three latest posts in a three-column row, then a hairline-framed strip for the monthly letter with the newsletter form slot.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"md-sec md-sec--notes","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull md-sec md-sec--notes"><!-- wp:group {"className":"md-wrap md-noteshead","layout":{"type":"default"}} -->
<div class="wp-block-group md-wrap md-noteshead"><!-- wp:heading {"level":2,"className":"md-h2"} -->
<h2 class="wp-block-heading md-h2">Field notes</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"md-link"} -->
<p class="md-link"><a href="/journal/">All notes</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"md-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group md-wrap"><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"className":"md-notes"} -->
<div class="wp-block-query md-notes"><!-- wp:post-template -->
<!-- wp:group {"className":"md-note sp-reveal sp-reveal--up","layout":{"type":"default"}} -->
<div class="wp-block-group md-note sp-reveal sp-reveal--up"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"md-note__img"} /-->
<!-- wp:post-date {"format":"<?php echo esc_attr( madoguchi_studio_t( 'date_fmt' ) ); ?>","className":"md-note__date"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"md-note__title"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --><!-- wp:group {"className":"md-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group md-wrap"><!-- wp:group {"className":"md-letter","layout":{"type":"default"}} -->
<div class="wp-block-group md-letter"><!-- wp:group {"className":"md-letter__text","layout":{"type":"default"}} -->
<div class="wp-block-group md-letter__text"><!-- wp:heading {"level":2,"className":"md-letter__title"} -->
<h2 class="wp-block-heading md-letter__title">The Second Window — a monthly letter from the counter</h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"md-letter__line"} -->
<p class="md-letter__line">First Thursday of each month: one counter, what changed, what did not.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"md-letter__form","layout":{"type":"default"}} -->
<div class="wp-block-group md-letter__form"><?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@madoguchi-studio.example',
	'label'   => madoguchi_studio_t( 'forms_email' ),
	'submit'  => madoguchi_studio_t( 'forms_subscribe' ),
	'notice'  => madoguchi_studio_t( 'forms_mail_notice' ),
	'subject' => madoguchi_studio_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
