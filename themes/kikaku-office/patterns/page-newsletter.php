<?php
/**
 * Title: Page: Launch Notes newsletter page
 * Slug: kikaku-office/page-newsletter
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Inserter: no
 * Description: Inner page: diagonal photo window over an emerald head, then the page content and one booking close.
 */
?>
<!-- wp:group {"className":"kk-head kk-head--ph kk-head--news","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-head kk-head--ph kk-head--news"><!-- wp:group {"className":"kk-head__win kk-head__win--ph","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__win kk-head__win--ph"><!-- wp:group {"className":"sp-parallax kk-par-6","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax kk-par-6"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kikaku_office_img( 'j1-record.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_j1' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-head__field","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__field"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kikaku_office_t( 'pg_newsletter_e' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--in"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--in"><?php echo esc_html( kikaku_office_t( 'pg_newsletter_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-lead kk-lead--in"} -->
<p class="kk-lead kk-lead--in"><?php echo esc_html( kikaku_office_t( 'pg_newsletter_l' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--intro","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--intro"><!-- wp:paragraph {"className":"kk-p kk-p--intro"} -->
<p class="kk-p kk-p--intro"><?php echo esc_html( kikaku_office_t( 'pg_newsletter_i' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--nl","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--nl"><!-- wp:group {"className":"kk-panel kk-panel--nl","layout":{"type":"default"}} -->
<div class="wp-block-group kk-panel kk-panel--nl"><!-- wp:heading {"level":3,"className":"kk-h3 kk-h3--s"} -->
<h3 class="wp-block-heading kk-h3 kk-h3--s"><?php echo esc_html( kikaku_office_t( 'newsletter_title' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_lead' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo shippress_form_slot( array(
	'kind'    => 'newsletter',
	'email'   => 'hello@kikaku-office.example',
	'label'   => kikaku_office_t( 'forms_email' ),
	'submit'  => kikaku_office_t( 'forms_subscribe' ),
	'notice'  => kikaku_office_t( 'forms_mail_notice' ),
	'subject' => kikaku_office_t( 'forms_mail_subject' ),
) ); ?></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--narrow"><!-- wp:heading {"level":2,"className":"kk-h2"} -->
<h2 class="wp-block-heading kk-h2"><?php echo esc_html( kikaku_office_t( 'newsletter_s0_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_s0_p0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_s0_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_s0_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--narrow"><!-- wp:heading {"level":2,"className":"kk-h2"} -->
<h2 class="wp-block-heading kk-h2"><?php echo esc_html( kikaku_office_t( 'newsletter_s1_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_s1_p0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:html -->
<ul class="kk-tick kk-tick--1"><li><?php echo esc_html( kikaku_office_t( 'newsletter_s1_p1' ) ); ?></li><li><?php echo esc_html( kikaku_office_t( 'newsletter_s1_p2' ) ); ?></li><li><?php echo esc_html( kikaku_office_t( 'newsletter_s1_p3' ) ); ?></li></ul>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_s1_p4' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--narrow","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--narrow"><!-- wp:heading {"level":2,"className":"kk-h2"} -->
<h2 class="wp-block-heading kk-h2"><?php echo esc_html( kikaku_office_t( 'newsletter_s2_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_s2_p0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_s2_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'newsletter_s2_p2' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-close kk-close--in","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kk-close kk-close--in"><!-- wp:html -->
<span class="kk-stub" aria-hidden="true"></span><span class="kk-ring kk-ring--c" aria-hidden="true"></span>
<!-- /wp:html -->
<!-- wp:heading {"level":2,"className":"kk-h2 kk-h2--c3"} -->
<h2 class="wp-block-heading kk-h2 kk-h2--c3"><?php echo esc_html( kikaku_office_t( 'cl_h' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"kk-close__btns","layout":{"type":"default"}} -->
<div class="wp-block-group kk-close__btns"><!-- wp:buttons {"className":"kk-btns"} -->
<div class="wp-block-buttons kk-btns"><!-- wp:button {"className":"kk-sq kk-sq--b kk-sq--cal"} -->
<div class="wp-block-button kk-sq kk-sq--b kk-sq--cal"><a class="wp-block-button__link wp-element-button" href="<?php echo kikaku_office_url( '/working-session/' ); ?>"><?php echo esc_html( kikaku_office_t( 'cta_book' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
