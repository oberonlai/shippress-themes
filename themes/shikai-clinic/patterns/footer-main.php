<?php
/**
 * Title: Footer: gradient with hours card
 * Slug: shikai-clinic/footer-main
 * Categories: shikai-clinic
 * Keywords: eye clinic, first visit, ophthalmology
 * Viewport Width: 1440
 * Inserter: no
 * Description: A rounded paper sheet lifts off a green gradient footer holding the nav row, a lead line, a photograph, the address and a circle-mark hours grid.
 */
?>
<!-- wp:group {"className":"sk-foot","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot"><!-- wp:group {"className":"sk-foot__in","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__in"><!-- wp:html -->
<div class="sk-foot__top"><a class="sk-foot__home" href="<?php echo shikai_clinic_url( '/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fl_home' ) ); ?></a><span class="sk-foot__links"><a href="<?php echo shikai_clinic_url( '/about/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fl_about' ) ); ?></a><a href="<?php echo shikai_clinic_url( '/tests/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fl_tests' ) ); ?></a><a href="<?php echo shikai_clinic_url( '/faq/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fl_faq' ) ); ?></a><a href="<?php echo shikai_clinic_url( '/contact/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fl_contact' ) ); ?></a><a href="<?php echo shikai_clinic_url( '/newsletter/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fl_notes' ) ); ?></a><a href="<?php echo shikai_clinic_url( '/privacy/' ); ?>"><?php echo esc_html( shikai_clinic_t( 'fl_privacy' ) ); ?></a></span><span class="sk-foot__pills"><a class="sk-pill sk-pill--white" href="<?php echo shikai_clinic_url( '/access/' ); ?>"><svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path d="M8 14.5s4.5-4.2 4.5-8A4.5 4.5 0 0 0 3.5 6.5c0 3.8 4.5 8 4.5 8Z" fill="none" stroke="currentColor" stroke-width="1.4"/><circle cx="8" cy="6.5" r="1.6" fill="currentColor"/></svg><?php echo esc_html( shikai_clinic_t( 'fl_access' ) ); ?></a><a class="sk-pill sk-pill--white" href="<?php echo shikai_clinic_url( '/faq/' ); ?>"><svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path d="M2.5 3.5h11v7h-6l-3 2.5v-2.5h-2Z" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg><?php echo esc_html( shikai_clinic_t( 'fl_faq2' ) ); ?></a></span></div>
<!-- /wp:html --><!-- wp:paragraph {"className":"sk-foot__lead"} -->
<p class="sk-foot__lead"><?php echo esc_html( shikai_clinic_t( 'foot_lead' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:group {"className":"sk-foot__cols","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__cols"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"sk-foot__photo"} -->
<figure class="wp-block-image size-large sk-foot__photo"><img src="<?php echo shikai_clinic_img( 'p17-child-check.webp' ); ?>" alt="<?php echo shikai_clinic_a( 'alt_p17' ); ?>"/></figure>
<!-- /wp:image --><!-- wp:group {"className":"sk-foot__addr","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__addr"><!-- wp:html -->
<p class="sk-foot__wm"><span><?php echo esc_html( shikai_clinic_t( 'wm_name' ) ); ?></span> <small><?php echo esc_html( shikai_clinic_t( 'wm_sub' ) ); ?></small></p>
<!-- /wp:html --><!-- wp:paragraph {"className":""} -->
<p class=""><?php echo shikai_clinic_lines( 'foot_addr' ); ?></p>
<!-- /wp:paragraph --><!-- wp:paragraph {"className":"sk-foot__small"} -->
<p class="sk-foot__small"><?php echo esc_html( shikai_clinic_t( 'foot_walk' ) ); ?></p>
<!-- /wp:paragraph --><!-- wp:html -->
<p class="sk-foot__contact"><a href="tel:+00000000000"><?php echo esc_html( shikai_clinic_t( 'foot_phone' ) ); ?></a><br><a href="mailto:visits@shikai-clinic.example">visits@shikai-clinic.example</a><br><a href="mailto:hello@shikai-clinic.example">hello@shikai-clinic.example</a></p>
<!-- /wp:html --></div>
<!-- /wp:group --><!-- wp:group {"className":"sk-foot__hours","layout":{"type":"default"}} -->
<div class="wp-block-group sk-foot__hours"><!-- wp:group {"className":"sk-hourscard","layout":{"type":"default"}} -->
<div class="wp-block-group sk-hourscard"><!-- wp:table {"className":"sk-hours","hasFixedLayout":true} -->
<figure class="wp-block-table sk-hours"><table class="has-fixed-layout"><thead><tr><th><?php echo esc_html( shikai_clinic_t( 'hrs_hours' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_mon' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_tue' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_wed' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_thu' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_fri' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_sat' ) ); ?></th><th><?php echo esc_html( shikai_clinic_t( 'day_sun' ) ); ?></th></tr></thead><tbody><tr><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'hrs_morning' ) ); ?></span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td>△</td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td>△</td><td>–</td></tr><tr><td><span class="sk-cell-label"><?php echo esc_html( shikai_clinic_t( 'hrs_afternoon' ) ); ?></span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td><span class="sk-o">○</span></td><td>–</td><td>–</td></tr></tbody></table></figure>
<!-- /wp:table --><!-- wp:paragraph {"className":"sk-hourscard__key"} -->
<p class="sk-hourscard__key"><?php echo esc_html( shikai_clinic_t( 'hrs_legend' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sk-foot__note"} -->
<p class="sk-foot__note"><?php echo esc_html( shikai_clinic_t( 'foot_note' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><!-- wp:paragraph {"className":"sk-foot__copy"} -->
<p class="sk-foot__copy"><?php echo esc_html( shikai_clinic_t( 'foot_copy' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
