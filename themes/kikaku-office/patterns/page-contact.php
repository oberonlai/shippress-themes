<?php
/**
 * Title: Page: Contact page
 * Slug: kikaku-office/page-contact
 * Categories: kikaku-office
 * Keywords: consulting, startup
 * Viewport Width: 1440
 * Inserter: no
 * Description: Inner page: diagonal photo window over an emerald head, then the page content and one booking close.
 */
?>
<!-- wp:group {"className":"kk-head kk-head--ph kk-head--contact","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kk-head kk-head--ph kk-head--contact"><!-- wp:group {"className":"kk-head__win kk-head__win--ph","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__win kk-head__win--ph"><!-- wp:group {"className":"sp-parallax kk-par-6","layout":{"type":"default"}} -->
<div class="wp-block-group sp-parallax kk-par-6"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo kikaku_office_img( 'f1-entrance.webp' ); ?>" alt="<?php echo kikaku_office_a( 'alt_f1' ); ?>"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-head__field","layout":{"type":"default"}} -->
<div class="wp-block-group kk-head__field"><!-- wp:paragraph {"className":"kk-eyebrow"} -->
<p class="kk-eyebrow"><?php echo esc_html( kikaku_office_t( 'pg_contact_e' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"kk-h1 kk-h1--in"} -->
<h1 class="wp-block-heading kk-h1 kk-h1--in"><?php echo esc_html( kikaku_office_t( 'pg_contact_h' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-lead kk-lead--in"} -->
<p class="kk-lead kk-lead--in"><?php echo esc_html( kikaku_office_t( 'pg_contact_l' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in kk-in--intro","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in kk-in--intro"><!-- wp:paragraph {"className":"kk-p kk-p--intro"} -->
<p class="kk-p kk-p--intro"><?php echo esc_html( kikaku_office_t( 'pg_contact_i' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-in","layout":{"type":"default"}} -->
<div class="wp-block-group kk-in"><!-- wp:group {"className":"kk-two","layout":{"type":"default"}} -->
<div class="wp-block-group kk-two"><!-- wp:group {"className":"kk-two__l","layout":{"type":"default"}} -->
<div class="wp-block-group kk-two__l"><!-- wp:heading {"level":3,"className":"kk-h3 kk-h3--s"} -->
<h3 class="wp-block-heading kk-h3 kk-h3--s"><?php echo esc_html( kikaku_office_t( 'contact_s0_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'contact_s0_p0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'contact_s0_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kk-h3 kk-h3--s"} -->
<h3 class="wp-block-heading kk-h3 kk-h3--s"><?php echo esc_html( kikaku_office_t( 'contact_s1_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'contact_s1_p0' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'contact_s1_p1' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'contact_s1_p2' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"className":"kk-h3 kk-h3--s"} -->
<h3 class="wp-block-heading kk-h3 kk-h3--s"><?php echo esc_html( kikaku_office_t( 'contact_s2_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'contact_s2_p0' ) ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"kk-two__r","layout":{"type":"default"}} -->
<div class="wp-block-group kk-two__r"><!-- wp:group {"className":"kk-panel kk-panel--form","layout":{"type":"default"}} -->
<div class="wp-block-group kk-panel kk-panel--form"><!-- wp:heading {"level":3,"className":"kk-h3 kk-h3--s"} -->
<h3 class="wp-block-heading kk-h3 kk-h3--s"><?php echo esc_html( kikaku_office_t( 'contact_s3_h' ) ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"kk-p"} -->
<p class="kk-p"><?php echo esc_html( kikaku_office_t( 'contact_s3_p0' ) ); ?></p>
<!-- /wp:paragraph -->
<?php
ob_start(); ?>
<div class="wp-block-buttons kk-btns"><div class="wp-block-button kk-sq kk-sq--a kk-sq--mail"><a class="wp-block-button__link wp-element-button" href="mailto:hello@kikaku-office.example?subject=<?php echo rawurlencode( kikaku_office_t( 'contact_subject' ) ); ?>"><?php echo esc_html( kikaku_office_t( 'contact_email' ) ); ?></a></div>
</div>
<p class="kk-note"><?php echo esc_html( kikaku_office_t( 'ct_note' ) ); ?></p>
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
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
