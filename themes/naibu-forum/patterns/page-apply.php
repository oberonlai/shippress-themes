<?php
/**
 * Title: Page: Apply
 * Slug: naibu-forum/page-apply
 * Categories: naibu-forum
 * Inserter: no
 * Viewport Width: 1440
 * Description: Apply: tonal pair (apply / ask), the form slot with mailto fallback beside address and hours, four stages as rows, where to write.
 */
?>
<!-- wp:group {"tagName":"section","className":"nf-phead","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-phead"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'l_apply' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"fontSize":"display-l","className":"nf-h1 nf-h1--page"} -->
<h1 class="wp-block-heading nf-h1 nf-h1--page has-display-l-font-size"><?php echo esc_html( naibu_forum_t( 'pg_apply_h' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-lead nf-lead--page"} -->
<p class="nf-lead nf-lead--page"><?php echo esc_html( naibu_forum_t( 'pg_apply_lead' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--dark","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull nf-sec nf-sec--dark"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-pair sp-stagger","layout":{"type":"default"}} -->
<div class="wp-block-group nf-pair sp-stagger"><!-- wp:group {"className":"nf-card sp-reveal sp-reveal--up nf-card--citron","layout":{"type":"default"}} -->
<div class="wp-block-group nf-card sp-reveal sp-reveal--up nf-card--citron"><!-- wp:paragraph {"className":"nf-eye"} -->
<p class="nf-eye"><?php echo esc_html( naibu_forum_t( 'ap_c1_eye' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"fontSize":"card","className":"nf-card__h"} -->
<h3 class="wp-block-heading nf-card__h has-card-font-size"><?php echo esc_html( naibu_forum_t( 'ap_c1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-card__price"} -->
<p class="nf-card__price"><?php echo esc_html( naibu_forum_t( 'ap_c1_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-card__note"} -->
<p class="nf-card__note"><?php echo esc_html( naibu_forum_t( 'ap_c1_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"nf-btns"} -->
<div class="wp-block-buttons nf-btns"><!-- wp:button {"className":"nf-btn nf-btn--dark"} -->
<div class="wp-block-button nf-btn nf-btn--dark"><a class="wp-block-button__link wp-element-button" href="#apply-form"><?php echo esc_html( naibu_forum_t( 'ap_c1_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"nf-card__more"} -->
<p class="nf-card__more"><a href="#stages"><?php echo esc_html( naibu_forum_t( 'ap_c1_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-card sp-reveal sp-reveal--up nf-card--tonal","layout":{"type":"default"}} -->
<div class="wp-block-group nf-card sp-reveal sp-reveal--up nf-card--tonal"><!-- wp:paragraph {"className":"nf-eye"} -->
<p class="nf-eye"><?php echo esc_html( naibu_forum_t( 'ap_c2_eye' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":3,"fontSize":"card","className":"nf-card__h"} -->
<h3 class="wp-block-heading nf-card__h has-card-font-size"><?php echo esc_html( naibu_forum_t( 'ap_c2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-card__price"} -->
<p class="nf-card__price"><?php echo esc_html( naibu_forum_t( 'ap_c2_price' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-card__note"} -->
<p class="nf-card__note"><?php echo esc_html( naibu_forum_t( 'ap_c2_note' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:buttons {"className":"nf-btns"} -->
<div class="wp-block-buttons nf-btns"><!-- wp:button {"className":"nf-btn"} -->
<div class="wp-block-button nf-btn"><a class="wp-block-button__link wp-element-button" href="mailto:membership@naibuforum.example?subject=<?php echo rawurlencode( naibu_forum_t( 'forms_mail_subject_c' ) ); ?>"><?php echo esc_html( naibu_forum_t( 'ap_c2_cta' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --><!-- wp:paragraph {"className":"nf-card__more"} -->
<p class="nf-card__more"><a href="#contact"><?php echo esc_html( naibu_forum_t( 'ap_c2_more' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--paper","align":"full","layout":{"type":"default"}} -->
<section id="apply-form" class="wp-block-group alignfull nf-sec nf-sec--paper"><!-- wp:group {"className":"nf-in nf-apply","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in nf-apply"><!-- wp:group {"className":"nf-apply__l","layout":{"type":"default"}} -->
<div class="wp-block-group nf-apply__l"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'ap_pill1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"display-m","className":"nf-h2"} -->
<h2 class="wp-block-heading nf-h2 has-display-m-font-size"><?php echo esc_html( naibu_forum_t( 'ci_apply_0_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_apply_0_0' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_apply_0_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_apply_0_2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nf-pg__form","layout":{"type":"default"}} -->
<div class="wp-block-group nf-pg__form"><?php
ob_start(); ?>
<!-- wp:button {"className":"nf-btn"} -->
<div class="wp-block-button nf-btn"><a class="wp-block-button__link wp-element-button" href="mailto:membership@naibuforum.example?subject=<?php echo rawurlencode( naibu_forum_t( 'forms_apply_subject' ) ); ?>"><?php echo esc_html( naibu_forum_t( 'forms_contact_fallback' ) ); ?></a></div>
<!-- /wp:button -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => '<div class="wp-block-buttons nf-btns">' . $fallback . '</div>' ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-apply__r","layout":{"type":"default"}} -->
<div class="wp-block-group nf-apply__r"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"nf-ph"} -->
<figure class="wp-block-image size-full nf-ph"><img src="<?php echo naibu_forum_img( 'notice-drafts.webp' ); ?>" alt="<?php echo naibu_forum_a( 'alt_img18' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"nf-side","layout":{"type":"default"}} -->
<div class="wp-block-group nf-side"><!-- wp:heading {"level":3,"fontSize":"title","className":"nf-side__h"} -->
<h3 class="wp-block-heading nf-side__h has-title-font-size"><?php echo esc_html( naibu_forum_t( 'ap_side_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-side__p"} -->
<p class="nf-side__p"><?php echo esc_html( naibu_forum_t( 'foot_addr' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-side__p"} -->
<p class="nf-side__p"><?php echo esc_html( naibu_forum_t( 'foot_hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--cool","align":"full","layout":{"type":"default"}} -->
<section id="stages" class="wp-block-group alignfull nf-sec nf-sec--cool"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-head nf-head--text","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head nf-head--text"><!-- wp:group {"className":"nf-head__l","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__l"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'ap_pill2' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"display-m","className":"nf-h2"} -->
<h2 class="wp-block-heading nf-h2 has-display-m-font-size"><?php echo esc_html( naibu_forum_t( 'ci_apply_1_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-head__r","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__r"><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_apply_1_0' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-drows nf-drows--wide","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drows nf-drows--wide"><!-- wp:group {"className":"nf-drow","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drow"><!-- wp:paragraph {"className":"nf-drow__t"} -->
<p class="nf-drow__t"><?php echo esc_html( naibu_forum_t( 'ap_st_1_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nf-drow__b","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drow__b"><!-- wp:heading {"level":3,"fontSize":"title","className":"nf-drow__h"} -->
<h3 class="wp-block-heading nf-drow__h has-title-font-size"><?php echo esc_html( naibu_forum_t( 'ap_st_1_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-drow__p"} -->
<p class="nf-drow__p"><?php echo esc_html( naibu_forum_t( 'ap_st_1_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-drow","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drow"><!-- wp:paragraph {"className":"nf-drow__t"} -->
<p class="nf-drow__t"><?php echo esc_html( naibu_forum_t( 'ap_st_2_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nf-drow__b","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drow__b"><!-- wp:heading {"level":3,"fontSize":"title","className":"nf-drow__h"} -->
<h3 class="wp-block-heading nf-drow__h has-title-font-size"><?php echo esc_html( naibu_forum_t( 'ap_st_2_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-drow__p"} -->
<p class="nf-drow__p"><?php echo esc_html( naibu_forum_t( 'ap_st_2_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-drow","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drow"><!-- wp:paragraph {"className":"nf-drow__t"} -->
<p class="nf-drow__t"><?php echo esc_html( naibu_forum_t( 'ap_st_3_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nf-drow__b","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drow__b"><!-- wp:heading {"level":3,"fontSize":"title","className":"nf-drow__h"} -->
<h3 class="wp-block-heading nf-drow__h has-title-font-size"><?php echo esc_html( naibu_forum_t( 'ap_st_3_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-drow__p"} -->
<p class="nf-drow__p"><?php echo esc_html( naibu_forum_t( 'ap_st_3_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-drow","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drow"><!-- wp:paragraph {"className":"nf-drow__t"} -->
<p class="nf-drow__t"><?php echo esc_html( naibu_forum_t( 'ap_st_4_t' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"nf-drow__b","layout":{"type":"default"}} -->
<div class="wp-block-group nf-drow__b"><!-- wp:heading {"level":3,"fontSize":"title","className":"nf-drow__h"} -->
<h3 class="wp-block-heading nf-drow__h has-title-font-size"><?php echo esc_html( naibu_forum_t( 'ap_st_4_h' ) ); ?></h3>
<!-- /wp:heading --><!-- wp:paragraph {"className":"nf-drow__p"} -->
<p class="nf-drow__p"><?php echo esc_html( naibu_forum_t( 'ap_st_4_p' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"nf-sec nf-sec--paper","align":"full","layout":{"type":"default"}} -->
<section id="contact" class="wp-block-group alignfull nf-sec nf-sec--paper"><!-- wp:group {"className":"nf-in","layout":{"type":"default"}} -->
<div class="wp-block-group nf-in"><!-- wp:group {"className":"nf-head nf-head--text","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head nf-head--text"><!-- wp:group {"className":"nf-head__l","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__l"><!-- wp:paragraph {"className":"nf-pill"} -->
<p class="nf-pill"><?php echo esc_html( naibu_forum_t( 'ap_pill3' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"fontSize":"display-m","className":"nf-h2"} -->
<h2 class="wp-block-heading nf-h2 has-display-m-font-size"><?php echo esc_html( naibu_forum_t( 'ci_apply_2_h' ) ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --><!-- wp:group {"className":"nf-head__r","layout":{"type":"default"}} -->
<div class="wp-block-group nf-head__r"><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_apply_2_0' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_apply_2_1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"nf-body"} -->
<p class="nf-body"><?php echo esc_html( naibu_forum_t( 'ci_apply_2_2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
