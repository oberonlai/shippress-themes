<?php
/**
 * Title: Home: slate quick-link band
 * Slug: kurashi-clinic/front-links
 * Categories: kurashi-clinic
 * Keywords: clinic, links
 * Viewport Width: 1440
 * Description: A full-bleed slate band with eight outline link buttons (four by two) and a vertical "Quick links" label at the right edge.
 */
?>
<!-- wp:group {"className":"kc-links","tagName":"section","align":"full","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull kc-links"><!-- wp:html -->
<div class="kc-links__in"><div class="kc-links__grid">
<a class="kc-link" href="<?php echo kurashi_clinic_url( '/rooms/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ql_1' ) ); ?></a>
<a class="kc-link" href="<?php echo kurashi_clinic_url( '/who-we-see/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ql_2' ) ); ?></a>
<a class="kc-link" href="<?php echo kurashi_clinic_url( '/first-visit/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ql_3' ) ); ?></a>
<a class="kc-link" href="<?php echo kurashi_clinic_url( '/fees/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ql_4' ) ); ?></a>
<a class="kc-link" href="<?php echo kurashi_clinic_url( '/therapists/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ql_5' ) ); ?></a>
<a class="kc-link" href="<?php echo kurashi_clinic_url( '/stories/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ql_6' ) ); ?></a>
<a class="kc-link" href="<?php echo kurashi_clinic_url( '/about/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ql_7' ) ); ?></a>
<a class="kc-link" href="<?php echo kurashi_clinic_url( '/contact/' ); ?>"><?php echo esc_html( kurashi_clinic_t( 'ql_8' ) ); ?></a>
</div><p class="kc-links__label"><?php echo esc_html( kurashi_clinic_t( 'ql_label' ) ); ?></p></div>
<!-- /wp:html --></section>
<!-- /wp:group -->
