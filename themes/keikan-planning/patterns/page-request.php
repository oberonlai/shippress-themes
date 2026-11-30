<?php
/**
 * Title: Page: request a note
 * Slug: keikan-planning/page-request
 * Categories: keikan-planning
 * Keywords: planning, pre-application, site, note
 * Viewport Width: 1440
 * Description: Split header with the desk photograph, a strip with email, hours and address, what to send, the contact form slot with a mailto fallback, what happens next and the office.
 */
?>
<!-- wp:group {"className":"kp-ph","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-ph"><!-- wp:group {"className":"kp-ph__text","layout":{"type":"default"}} -->
<div class="wp-block-group kp-ph__text"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'rq_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'rq_label_n' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"kp-h1 kp-h1--ph"} -->
<h1 class="wp-block-heading kp-h1 kp-h1--ph"><?php echo esc_html( keikan_planning_t( 'rq_h1' ) ); ?></h1>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-lede"} -->
<p class="kp-lede"><?php echo esc_html( keikan_planning_t( 'rq_lede' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-ph__photo","layout":{"type":"default"}} -->
<div class="wp-block-group kp-ph__photo"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"kp-ph__fig"} -->
<figure class="wp-block-image size-full kp-ph__fig"><img src="<?php echo keikan_planning_img( 'p15-desk.webp' ); ?>" alt="<?php echo keikan_planning_a( 'alt_p15' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-strip","align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull kp-strip"><!-- wp:group {"className":"kp-in kp-strip__in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in kp-strip__in"><!-- wp:group {"className":"kp-cell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'rq_s1_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'rq_s1_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'rq_s1_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-cell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'rq_s2_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'rq_s2_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'rq_s2_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-cell","layout":{"type":"default"}} -->
<div class="wp-block-group kp-cell"><!-- wp:paragraph {"className":"kp-cell__meta"} -->
<p class="kp-cell__meta"><span class="kp-cell__n"><?php echo esc_html( keikan_planning_t( 'rq_s3_n' ) ); ?></span><span class="kp-cell__c"><?php echo esc_html( keikan_planning_t( 'rq_s3_c' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-cell__t"} -->
<p class="kp-cell__t"><?php echo esc_html( keikan_planning_t( 'rq_s3_t' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'rq_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_01' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'rq_1_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'rq_1_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'rq_1_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec kp-sec--pale","tagName":"section","align":"full","anchor":"request-form","layout":{"type":"default"}} -->
<section id="request-form" class="wp-block-group alignfull kp-sec kp-psec kp-sec--pale"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'rq_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_02' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'rq_form_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body"} -->
<p class="kp-body"><?php echo esc_html( keikan_planning_t( 'rq_form_lead' ) ); ?></p>
<!-- /wp:paragraph --><?php
ob_start(); ?>
<!-- wp:buttons {"className":"kp-btn-wrap"} -->
<div class="wp-block-buttons kp-btn-wrap"><!-- wp:button {"className":"kp-btn"} -->
<div class="wp-block-button kp-btn"><a class="wp-block-button__link wp-element-button" href="mailto:requests@keikanplanning.example?subject=<?php echo rawurlencode( keikan_planning_t( 'forms_mail_subject_request' ) ); ?>"><?php echo esc_html( keikan_planning_t( 'contact_email' ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php
$fallback = ob_get_clean();
echo shippress_form_slot( array( 'kind' => 'contact', 'fallback' => $fallback ) );
?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'rq_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_03' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'rq_2_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'rq_2_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'rq_2_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group --><!-- wp:group {"className":"kp-sec kp-psec kp-sec--pale","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kp-sec kp-psec kp-sec--pale"><!-- wp:group {"className":"kp-in","layout":{"type":"default"}} -->
<div class="wp-block-group kp-in"><!-- wp:group {"className":"kp-col","layout":{"type":"default"}} -->
<div class="wp-block-group kp-col"><!-- wp:paragraph {"className":"kp-label"} -->
<p class="kp-label"><span class="kp-label__t"><?php echo esc_html( keikan_planning_t( 'rq_label' ) ); ?></span><span class="kp-label__n"><?php echo esc_html( keikan_planning_t( 'no_04' ) ); ?></span></p>
<!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"kp-h2"} -->
<h2 class="wp-block-heading kp-h2"><?php echo esc_html( keikan_planning_t( 'rq_3_h' ) ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'rq_3_p1' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"kp-body sp-reveal sp-reveal--up"} -->
<p class="kp-body sp-reveal sp-reveal--up"><?php echo esc_html( keikan_planning_t( 'rq_3_p2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
